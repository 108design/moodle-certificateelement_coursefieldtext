<?php
/**
 * This file is part of Moodle - https://moodle.org/
 *
 * Moodle is free software: you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 *
 * Moodle is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
 * GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License
 * along with Moodle. If not, see <https://www.gnu.org/licenses/>.
 *
 */
// Copyright (C) 2026 Andreas Giesen. See LICENSE.md.
/**
 * @package certificateelement_coursefieldtext
 * @copyright 2026 Andreas Giesen <andreas@108design.com>
 * @license http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
namespace certificateelement_coursefieldtext;
defined('MOODLE_INTERNAL') || die();

/** Read current course layout without creating issues or reading recipient data. */
final class course_preview {
    public const PATH = '/admin/tool/certificate/element/coursefieldtext/preview.php';

    /** Only saved, accessible Course certificate activities in this course are choices. */
    public static function activities(\stdClass $course): array {
        if ($course->id <= SITEID || !has_capability('moodle/course:update', \context_course::instance($course->id)) ||
                !get_config('mod_coursecertificate', 'version')) {
            return [];
        }
        $result = [];
        foreach (get_fast_modinfo($course)->get_instances_of('coursecertificate') as $cm) {
            if ($cm->uservisible) {
                $result[$cm->id] = $cm;
            }
        }
        return $result;
    }

    /** Resolve the saved activity, never a template supplied by the request. */
    public static function template(\stdClass $course, int $cmid): \tool_certificate\template {
        global $DB;
        require_capability('moodle/course:update', \context_course::instance($course->id));
        $activities = self::activities($course);
        if (!isset($activities[$cmid])) {
            throw new \moodle_exception('invalidpreviewactivity', 'certificateelement_coursefieldtext');
        }
        $activity = $DB->get_record('coursecertificate',
            ['id' => $activities[$cmid]->instance, 'course' => $course->id], 'id,template', MUST_EXIST);
        return \tool_certificate\template::instance((int)$activity->template);
    }

    public static function url(int $courseid, int $cmid = 0): \moodle_url {
        return new \moodle_url(self::PATH, ['courseid' => $courseid] + ($cmid ? ['cmid' => $cmid] : []));
    }

    public static function navigation($navigation, \stdClass $course, \context $context): void {
        if ($context->contextlevel !== CONTEXT_COURSE || !self::activities($course)) {
            return;
        }
        $node = $navigation->add(get_string('coursepreview', 'certificateelement_coursefieldtext'),
            self::url((int)$course->id), \navigation_node::TYPE_SETTING, null, 'coursefieldtext_preview');
        $node->set_force_into_more_menu(true);
    }

    /** Measure before returning HTML, including text that would stop an issue. */
    public static function render(\stdClass $course, int $cmid): string {
        return self::layout($course, $cmid, false);
    }

    /** Preview bytes only. Do not call the issue, file storage or signature workflows. */
    public static function pdf(\stdClass $course, int $cmid): string {
        return self::layout($course, $cmid, true);
    }

    private static function layout(\stdClass $course, int $cmid, bool $outputpdf): string {
        global $CFG;
        $template = self::template($course, $cmid);
        require_once($CFG->libdir . '/pdflib.php');
        $pdf = new \pdf();
        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(false);
        $pdf->SetTitle(get_string('coursepreview', 'certificateelement_coursefieldtext'));
        // Keep oversized content on its own page in the diagnostic copy.
        $pdf->SetAutoPageBreak(false, 0);
        $html = '';
        $index = 0;
        foreach ($template->get_pages() as $page) {
            $record = $page->to_record();
            $pdf->AddPage($record->width > $record->height ? 'L' : 'P', [$record->width, $record->height]);
            $pdf->SetMargins($record->leftmargin, 0, $record->rightmargin);
            $content = '';
            $results = [];
            foreach ($page->get_elements() as $element) {
                $fit = null;
                if ($element instanceof element) {
                    try {
                        $fit = $element->render_course_pdf($pdf, (int)$course->id);
                    } catch (\Exception $e) {
                        // Never present a failed probe as a pass or serve an incomplete PDF.
                        if ($outputpdf) {
                            throw $e;
                        }
                        $problem = $e instanceof \moodle_exception && $e->errorcode === 'middleneedsarea'
                            ? 'middleneedsarea' : 'fitunavailable';
                        $fit = new text_fit($element->get_display_name(), 0, null, 0, $problem);
                    }
                    $results[] = $fit;
                } else if ($outputpdf) {
                    self::draw_element($pdf, $element, $course);
                }
                if (!$outputpdf) {
                    $content .= self::render_element($element, $course, $fit);
                }
            }
            if ($outputpdf) {
                self::mark_preview($pdf, $results);
                continue;
            }
            $label = get_string('page', 'tool_certificate', ++$index);
            $html .= \html_writer::tag('section',
                \html_writer::tag('h3', $label, ['class' => 'h5']) .
                \html_writer::div(\html_writer::div($content, 'coursefieldtext-preview-page', [
                    'style' => 'width:' . (float)$record->width . 'mm;height:' . (float)$record->height . 'mm;',
                    'aria-label' => $label,
                ]), 'coursefieldtext-preview-scroll', ['tabindex' => '0', 'role' => 'region', 'aria-label' => $label]) .
                self::report($results, $label), ['class' => 'mb-4']);
        }
        return $outputpdf ? $pdf->Output('preview.pdf', 'S') : $html;
    }

    /** Keep the preview identifiable even when downloaded or printed. */
    private static function mark_preview(\pdf $pdf, array $results): void {
        $blocked = array_filter($results, static fn(text_fit $fit) => in_array($fit->status(), ['overflow', 'error'], true));
        $pdf->SetFont('freesans', 'B', 10);
        $pdf->SetTextColor(255, 255, 255);
        $pdf->SetFillColor(...($blocked ? [160, 25, 30] : [51, 65, 85]));
        $pdf->SetXY(0, 0);
        $pdf->Cell($pdf->getPageWidth(), 6, get_string($blocked ? 'pdfblocked' : 'pdfstamp',
            'certificateelement_coursefieldtext'), 0, 0, 'C', true, '', 1);
    }

    /** Render only known, non-personal elements. Never pass arbitrary HTML to TCPDF. */
    private static function draw_element(\pdf $pdf, \tool_certificate\element $element, \stdClass $course): void {
        $type = $element->get_element();
        $data = json_decode($element->get_data() ?: '{}', true);
        if ($type === 'border' && $element instanceof \certificateelement_border\element) {
            $element->render($pdf, true, null, null);
            return;
        }
        if ($type === 'image' || $type === 'coursefieldimg') {
            [$file, $width, $height] = self::image_data($element, $course, (array)$data);
            if (self::image_info($file) && $file->get_mimetype() !== 'image/svg+xml') {
                \tool_certificate\element_helper::render_image($pdf, $element, $file, [], $width, $height);
                return;
            }
            $text = s(get_string('previewmissingimage', 'certificateelement_coursefieldtext'));
        } else if ($type === 'program' || $type === 'text') {
            $value = $type === 'program' ? self::course_value($course, (string)($data['display'] ?? '')) :
                format_text($element->get_data(), FORMAT_HTML, ['context' => \context_course::instance($course->id),
                    'filter' => false]);
            $text = \customfield_multiline\limited_html::clean($value);
        } else {
            $text = self::placeholder($element);
        }
        if ($element->get_font() && $element->get_fontsize()) {
            \tool_certificate\element_helper::render_content($pdf, $element, $text);
        } else {
            $pdf->SetFont('freesans', '', 10);
            $pdf->SetTextColor(50, 50, 50);
            $pdf->writeHTMLCell($element->get_width(), 0, $element->get_posx(), $element->get_posy(), $text);
        }
    }

    private static function placeholder(\tool_certificate\element $element): string {
        $key = ['userfield' => 'previewperson', 'userpicture' => 'previewperson', 'date' => 'previewdate',
            'flexdate' => 'previewdate', 'code' => 'previewcode'][$element->get_element()] ?? 'previewunsupported';
        return s(get_string($key, 'certificateelement_coursefieldtext', $element->get_display_name()));
    }

    /** A labelled, unscaled table keeps the measured result accessible on narrow screens. */
    private static function report(array $results, string $page): string {
        if (!$results) {
            return '';
        }
        $component = 'certificateelement_coursefieldtext';
        $table = new \html_table();
        $table->responsive = false;
        $table->attributes['class'] = 'table coursefieldtext-fit-table mb-0';
        $table->head = array_map(static fn($key) => get_string($key, $component),
            ['fitfield', 'fitrequired', 'fitavailable', 'fitstatus']);
        foreach ($results as $fit) {
            $status = $fit->status();
            $details = $fit->details();
            $failed = in_array($fit->problem, ['fitunavailable', 'middleneedsarea'], true);
            $result = $fit->problem ?: 'fit' . $status;
            $table->data[] = [
                $details->name,
                \html_writer::span($table->head[1], 'coursefieldtext-fit-label', ['aria-hidden' => 'true']) .
                    ($failed ? '—' : s($details->required)),
                \html_writer::span($table->head[2], 'coursefieldtext-fit-label', ['aria-hidden' => 'true']) .
                    ($fit->available === null ? '—' : s($details->available)),
                \html_writer::span(s(get_string($result, $component, $details)), 'coursefieldtext-status-' . $status),
            ];
        }
        $heading = get_string('fitheading', $component, $page);
        return \html_writer::tag('h4', $heading, ['class' => 'h5 mt-3']) .
            \html_writer::div(\html_writer::table($table), 'table-responsive',
                ['role' => 'region', 'tabindex' => 0, 'aria-label' => $heading]);
    }

    /** Deliberate allowlist: never call arbitrary recipient-dependent renderers. */
    private static function render_element(\tool_certificate\element $element, \stdClass $course, ?text_fit $fit): string {
        $type = $element->get_element();
        $data = json_decode($element->get_data() ?: '{}', true);
        if ($type === 'coursefieldtext' && $element instanceof element) {
            $html = $element->render_course_html((int)$course->id);
        } else if ($type === 'program') {
            $html = \tool_certificate\element_helper::render_html_content($element,
                self::course_value($course, is_array($data) ? (string)($data['display'] ?? '') : ''));
        } else if ($type === 'image' || $type === 'coursefieldimg') {
            [$file, $width, $height] = self::image_data($element, $course, (array)$data);
            $html = self::image($file, $width, $height, $element->get_display_name());
        } else if ($type === 'text') {
            $html = \tool_certificate\element_helper::render_html_content($element,
                format_text($element->get_data(), FORMAT_HTML, ['context' => \context_course::instance($course->id),
                    'filter' => false]));
        } else if ($type === 'border') {
            $html = $element->render_html();
        } else {
            $text = self::placeholder($element);
            if (!in_array($type, ['userfield', 'userpicture', 'date', 'flexdate', 'code'], true)) {
                $text = \html_writer::span($text, 'coursefieldtext-preview-placeholder');
            }
            $html = \tool_certificate\element_helper::render_html_content($element, $text);
        }
        $html = preview_html::dimensions($html);
        $page = $element->get_page()->to_record();
        $x = (float)$element->get_posx();
        $width = (float)$element->get_width();
        $image = in_array($type, ['image', 'coursefieldimg'], true);
        if (!$image) {
            if ((int)$element->get_refpoint() === 1) {
                $width = $width ?: min($x - $page->leftmargin, $page->width - $page->rightmargin - $x) * 2;
                $x -= $width / 2;
            } else if ((int)$element->get_refpoint() === 2) {
                $width = $width ?: $x - $page->leftmargin;
                $x -= $width;
            } else {
                $width = $width ?: max(0, $page->width - $page->rightmargin - $x);
            }
        }
        $style = 'left:' . $x . 'mm;top:' . (float)$element->get_posy() . 'mm;font-size:' .
            max(1, (float)$element->get_fontsize()) . 'pt;';
        if (!$image) {
            $style .= 'width:' . max(0, $width) . 'mm;';
        }
        return \html_writer::div($html, 'coursefieldtext-preview-element', [
            'data-fit' => $fit?->status(),
            'style' => $style, 'data-preview-element' => $element->get_id(),
        ]);
    }

    /** Course data only; no grade, completion, enrolment, profile or issue queries. */
    private static function course_value(\stdClass $course, string $key): string {
        if ($key === 'coursefullname' || $key === 'courseshortname') {
            return s($key === 'coursefullname' ? $course->fullname : $course->shortname);
        }
        if ($key === 'courseid') {
            return s((string)$course->id);
        }
        if ($key === 'courseurl') {
            return s((new \moodle_url('/course/view.php', ['id' => $course->id]))->out(false));
        }
        if (str_starts_with($key, 'coursecustomfield_')) {
            $shortname = substr($key, strlen('coursecustomfield_'));
            foreach (\core_course\customfield\course_handler::create()->get_instance_data($course->id, true) as $value) {
                $field = $value->get_field();
                if ($field->get('shortname') !== $shortname) {
                    continue;
                }
                if (!in_array($field->get('type'), ['text', 'textarea', 'multiline', 'checkbox', 'select', 'date'], true)) {
                    return s(get_string('previewdynamic', 'certificateelement_coursefieldtext'));
                }
                if ($field->get('type') === 'textarea') {
                    return format_text((string)$value->get_value(), FORMAT_HTML,
                        ['context' => \context_course::instance($course->id), 'filter' => false]);
                }
                $export = (string)$value->export_value();
                if ($field->get('type') === 'multiline') {
                    return \customfield_multiline\text::export_to_html($export);
                }
                return s($export);
            }
            return '';
        }
        return s(get_string('previewdynamic', 'certificateelement_coursefieldtext'));
    }

    /** Shared, course-scoped image selection for both views. */
    private static function image_data(\tool_certificate\element $element, \stdClass $course, array $data): array {
        $type = $element->get_element();
        if ($type === 'image' && $element instanceof \certificateelement_image\element) {
            $file = $element->get_file();
            if ($element->is_background()) {
                $page = $element->get_page()->to_record();
                return [$file, (float)$page->width, (float)$page->height];
            }
        } else if ($type === 'coursefieldimg' && class_exists('\certificateelement_coursefieldimg\image_source')) {
            $file = \certificateelement_coursefieldimg\image_source::resolve((int)$course->id, (int)($data['fieldid'] ?? 0));
        }
        return [$file ?? null, (float)($data['width'] ?? 0), (float)($data['height'] ?? 0)];
    }

    private static function image_info(?\stored_file $file): ?array {
        if (!$file || $file->is_external_file() || $file->get_filesize() > 10 * 1024 * 1024 || !$info = $file->get_imageinfo()) {
            return null;
        }
        if (!in_array($info['mimetype'], ['image/png', 'image/jpeg', 'image/gif', 'image/webp'], true) ||
                $info['width'] * $info['height'] > 16000000) {
            return null;
        }
        return $info;
    }

    /** Inline only recognised raster bytes; native pluginfile permissions remain unchanged. */
    private static function image(?\stored_file $file, float $width, float $height, string $alt): string {
        if (!$info = self::image_info($file)) {
            return \html_writer::span(s(get_string('previewmissingimage', 'certificateelement_coursefieldtext')));
        }
        $url = 'data:' . $info['mimetype'] . ';base64,' . base64_encode($file->get_content());
        return \tool_certificate\element_helper::render_image_html($url, $info, $width, $height, $alt);
    }
}

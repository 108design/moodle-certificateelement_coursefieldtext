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
$string['pluginname'] = 'Certificate Multitool – Cert. Element';
$string['elementname'] = 'Certificate Multitool – Cert. Element';
$string['choosefield'] = 'Choose a Certificate Multitool – Custom Field course field';
$string['missingfield'] = 'Missing course field: {$a}';
$string['coursefield'] = 'Course field';
$string['coursefield_help'] = 'Choose a Certificate Multitool – Custom Field course field. Enter the text in course settings. This element applies the template font, size, colour, width and text alignment to all lines.';
$string['previewcourse'] = 'Preview course';
$string['previewcourse_help'] = 'Optional course used only for the designer and preview PDF. You must be allowed to edit the course. Issued certificates use their saved course values, independently of this preview selection.';
$string['issuance'] = 'Issued text';
$string['issuancesummary'] = 'Issued certificates use the course text saved at issuance.';
$string['issuance_help'] = 'Later course changes do not change the saved text of existing certificates. Missing saved values remain empty.';
$string['privacy:metadata'] = 'Certificate values and recipient data are stored and processed by Certificate manager and the Moodle custom fields subsystem.';
$string['adminhelp'] = 'Help: Certificate Multitool – Cert. Element';
$string['adminhelptopics'] = 'Help topics';
$string['adminhelpmore'] = 'More in the help panel';
$string['overview'] = 'Course field text';
$string['overview_help'] = 'Choose a multiline course field and set its presentation in the certificate template.';
$string['adminhelp_overview'] = 'Set up the text block';
$string['adminhelp_overview_article'] = '<p>Create a Certificate Multitool – Custom Field course field and enter the required lines in course settings. Add Certificate Multitool – Cert. Element to a certificate template and select that field.</p><p>Set font, size, colour, "Line height", "Text alignment" and width in the element. With centre alignment, position X is the middle of the text block. Width limits wrapping; a long line may wrap again. Leave "Line height" empty for the previous default or enter a font-size factor such as 1.0 for compact lines. Choose text mode and optional text alignment for each field in course settings. "Use template alignment" retains template alignment; an explicit course choice applies inside the same block. Width and position remain in the template; lists and emphasis are retained while HTML attributes are removed. With an area height, position Y marks the upper area edge and "Top" or "Bottom" aligns text inside that area. Without a height, position Y remains the legacy upper or lower text anchor. An explicit course-field choice overrides this default. A "Preview course" lets you inspect a course you may edit. The dashed box in the certificate editor shows width and area height even when the text is empty; it is not included in the PDF. "Middle" vertically centres the entire text block within the fixed area. It requires an area height in the certificate element.</p><p>"Small text size (%)" controls only text marked with small. At 60% and font size 45 it becomes 27. The order in the course field places the smaller text above or below the main line. Area height and "Middle" align the whole block. Save the course field again using "Limited HTML" to enable small.</p>';
$string['adminhelp_issuance'] = 'Saved certificate text';
$string['adminhelp_issuance_article'] = '<p>Use the Course certificate activity to pass course values to new issues. Other issuing integrations must supply the same exported course-field data. An issue without the selected saved value displays no text; it never reads the current course value as a fallback.</p><p>Changing course text affects new issues only. Regeneration reuses the saved text; layout and field selection still follow the current template. Changing a field shortname requires selecting it again for future issues. Existing PDFs remain unchanged until regenerated.</p>';

$string['lineheight'] = 'Line height';
$string['lineheight_help'] = 'Font-size factor from 0.5 to 3, for example 1.0 for compact lines or 1.25 for more spacing. Decimal points and commas are accepted. Leave empty to keep the PDF renderer default. Values below 1 may overlap depending on the font. Also applies to wrapped lines and lists.';
$string['invalidlineheight'] = 'Enter a factor between 0.5 and 3, or leave empty for the default.';

$string['verticalanchor'] = 'Vertical alignment';
$string['anchortop'] = 'Top';
$string['anchormiddle'] = 'Middle';
$string['anchorbottom'] = 'Bottom';
$string['verticalanchor_help'] = 'Default for courses using Inherit from template. With an area height, top aligns text at position Y and bottom at position Y plus area height. Without an area height, top places the upper text edge at position Y and bottom places the lower text edge at position Y. An explicit course selection overrides this default. Regenerated PDFs use the current template layout. Middle vertically centres the entire text block within the fixed area. It requires an area height in the certificate element.';
$string['invalidanchor'] = 'Choose "Top", "Middle" or "Bottom".';
$string['textaboveedge'] = 'The text block does not fit above its bottom anchor on this page. Increase position Y or width, or reduce font size or line height.';

$string['areaheight'] = 'Area height (mm)';
$string['areaheight_help'] = 'Optional text area in millimetres. Position Y always marks the top of this area. Top aligns text to its upper edge; bottom aligns it to position Y plus the area height. The course selection overrides the element default. Leave blank to retain legacy behaviour: Top or bottom refers directly to position Y. PDF generation rejects text taller than the area with an error; enlarge the area or adjust text, width, font size or line height. In the certificate editor, a dashed box shows the configured width and area height, even when the text is empty. It does not appear in the PDF. Middle distributes remaining space equally above and below the text block.';
$string['invalidareaheight'] = 'Enter a positive area height in millimetres or leave blank for legacy anchoring.';
$string['areaoutsidepage'] = 'The entire text area must fit on the certificate page. Adjust position Y or the area height.';
$string['textoutsidearea'] = 'The text in "{$a->name}" exceeds the available height by {$a->excess}. It needs {$a->required} but only {$a->available} is available. Shorten the text or adjust the template.';

$string['coursepreview'] = 'Certificate preview';
$string['invalidpreviewactivity'] = 'Choose an available Course certificate activity from this course.';
$string['previewsummary'] = 'This preview uses saved course values. The table below each page shows the text heights measured in the PDF. Fonts and line breaks in the browser may differ.';
$string['previewactivity'] = 'Course certificate activity';
$string['previewactivity_help'] = 'You need course editing rights and access to the activity. Choose a saved Course certificate activity in this course. Its assigned template is used for the preview. Save changes to course values or the template selection first, then reload the preview.';
$string['choosepreviewactivity'] = 'Choose an activity';
$string['showpreview'] = 'Show preview';
$string['refreshpreview'] = 'Refresh preview';
$string['editpreviewcourse'] = 'Edit course values';
$string['previewnoactivities'] = 'This course has no available Course certificate activity. Check activity visibility and access permissions, or create an activity with a certificate template.';
$string['previewperson'] = '[Participant name]';
$string['previewdate'] = '[Issue date]';
$string['previewcode'] = '[Certificate code]';
$string['previewdynamic'] = '[Issue-specific value]';
$string['previewmissingimage'] = '[Image unavailable in preview]';
$string['previewunsupported'] = '[{$a}]';
$string['preview'] = 'About the certificate preview';
$string['preview_help'] = 'Red means the text or its area extends beyond a limit. Yellow means less than one line remains. Open the PDF to check the layout without issuing a certificate.';
$string['adminhelp_preview'] = 'Check a course certificate';
$string['adminhelp_preview_article'] = '<p>Open "More" → "Certificate preview" in the course. If several activities are available, choose one and select "Show preview". The preview uses the template assigned to that activity.</p><p>Check the table below each page. The PDF measurement includes line breaks and list spacing. A red outline flags a problem. A yellow outline means the text fits with less than one standard line to spare. Dotted outlines show the other fixed areas. Fields without a fixed height have no area limit. Check their position in the PDF.</p><p>Use "Edit course values" to shorten the text. Save your changes, return here and select "Refresh preview". Changing a shared template affects other courses too.</p><p>"Open PDF preview" opens a marked copy in a new tab. It shows saved course fields, including hidden certificate fields, and available raster images. Names, dates, codes and unsupported elements use placeholders. Check the space around them. The preview leaves the designer settings and issued certificates unchanged.</p>';

$string['middleneedsarea'] = 'Set an area height in the certificate element to vertically centre the text.';

$string['smalltextsize'] = 'Small text size (%)';
$string['smalltextsize_help'] = 'Size for text marked with small in HTML mode: 10 to 100 percent of this element font size, default 60. For example, 45 at 60% becomes 27. Enter &lt;small&gt;Extra text&lt;/small&gt;&lt;br&gt;Certificate in the course field, or reverse the order, and save using "Limited HTML". Nested small does not shrink further. Position, area height and vertical alignment still apply to the whole block. Previously saved HTML enables small only after saving again in HTML mode; existing issues retain their interpretation.';
$string['invalidsmalltextsize'] = 'Enter a percentage from 10 to 100, or leave empty for 60%.';

$string['documenttitle'] = 'Use this content as the PDF document title';
$string['documenttitle_help'] = 'Uses the selected field’s text saved at issuance as the PDF document title. Formatting and line breaks become plain text. An empty value keeps the existing title.';
$string['adminhelp_documenttitle'] = 'PDF document title';
$string['adminhelp_documenttitle_article'] = '<p>Enable "Use this content as the PDF document title" on the element whose selected course field should name the PDF in document properties. Each issued certificate uses its own saved text, even if the course text changes later. HTML formatting is removed, entities are decoded and line breaks become spaces.</p><p>Enable this option for only one element per template. If several enabled elements have text, the last one rendered sets the title. The option is off by default; an empty saved value keeps the existing title. The visible text, template name and filename stay unchanged.</p><p>Saving this setting does not regenerate existing PDFs. It applies when a PDF is generated for an issue. A preview without an issue snapshot keeps the standard title.</p>';
$string['openpdf'] = 'Open PDF preview';
$string['pdfstamp'] = 'Certificate preview';
$string['pdfblocked'] = 'Certificate preview • Check the highlighted text areas before issuing';
$string['fitfield'] = 'Text element';
$string['fitrequired'] = 'Required';
$string['fitavailable'] = 'Available';
$string['fitstatus'] = 'Result';
$string['fitheading'] = 'PDF text check for {$a}';
$string['fitmm'] = '{$a} mm';
$string['fitfits'] = 'Fits';
$string['fitauto'] = 'No fixed height';
$string['fittight'] = 'Fits with less than one line to spare';
$string['fitoverflow'] = 'Exceeds height by {$a->excess}';
$string['fitunavailable'] = 'Could not measure this field. Check the font and template settings.';

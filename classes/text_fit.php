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

/** One PDF cell measurement in millimetres. Round only for display. */
final class text_fit {
    public const EPSILON = 0.0000001;

    public function __construct(
        public string $name,
        public float $required,
        public ?float $available,
        public float $line,
        public string $problem = '',
    ) {
    }

    /** The warning threshold uses the template's normal line height. */
    public function status(): string {
        if ($this->problem !== '') {
            return 'error';
        }
        if ($this->available === null) {
            return 'auto';
        }
        $remaining = $this->available - $this->required;
        if ($remaining < -self::EPSILON) {
            return 'overflow';
        }
        return $this->required > 0 && $remaining + self::EPSILON < $this->line ? 'tight' : 'fits';
    }

    /** Keep even a sub-hundredth overflow visible. */
    public static function mm(float $value): string {
        $number = $value > 0 && $value < 0.005 ? '< ' . format_float(0.01, 2) : format_float($value, 2);
        return get_string('fitmm', 'certificateelement_coursefieldtext', $number);
    }

    public function details(): \stdClass {
        return (object)[
            'name' => s($this->name),
            'required' => self::mm($this->required),
            'available' => self::mm((float)$this->available),
            'excess' => self::mm(max(0, $this->required - (float)$this->available)),
        ];
    }
}

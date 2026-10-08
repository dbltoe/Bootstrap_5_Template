<?php
// @license GNU General Public License v2.0 (https://www.gnu.org/licenses/old-licenses/gpl-2.0.html)

declare(strict_types=1);
/**
 * @copyright Copyright 2026 lat9 (https://vinosdefrutastropicales.com)
 *
 * BOOTSTRAP v4.0.0
 */
namespace Zencart\Plugins\Admin\Bootstrap5Template;

use Zencart\Templates\TemplateSelect as TemplateSelect;

if (!defined('IS_ADMIN_FLAG')) {
    die('Illegal Access');
}

class Bs5tColors
{
    private \queryFactory $db;
    protected ?int $groupId;
    protected array $bootstrapTemplates;
    protected string $selectedTemplate;
    protected ?array $inheritedColorValues = null;
    protected ?array $childColorValues = null;
    protected ?array $baseColorValues = null;
    protected ?TemplateSelect $templateSelect = null;

    public function __construct()
    {
        if (!defined('IS_ADMIN_FLAG') || IS_ADMIN_FLAG !== true) {
            return;
        }

        global $db, $template_dir;
        $this->db = $db;

        $sqlGroup =
            "SELECT configuration_group_id
               FROM " . TABLE_CONFIGURATION_GROUP . "
              WHERE configuration_group_title = 'Bootstrap 5 Plugin Template Colors'";
        $groupID = $this->db->Execute($sqlGroup, 1);
        $this->groupId = ($groupID->EOF) ? null : (int)$groupID->fields['configuration_group_id'];
        if ($this->groupId === null) {
            return;
        }

        // -----
        // The templates this tool edits: the Bootstrap 5 Plugin Template and any child template built
        // on it, found through the inheritance chain -- the same test the storefront uses
        // (bs5t_template_active()). Not the manifests' 'isBootstrap' flag: this template
        // doesn't set it, and lat9's Bootstrap4 package does, so that test listed the wrong
        // templates when both were installed and none at all (a fatal) when only this one was.
        //
        $resolver = new \Zencart\ResourceLoaders\TemplateResolver();
        $template_info = zen_get_catalog_template_directories();
        foreach ($template_info as $key => $info) {
            if (!in_array('bootstrap5_template', $resolver->getTemplateInheritanceChain((string)$key), true)) {
                unset($template_info[$key]);
            }
        }
        $this->bootstrapTemplates = $template_info;
        if ($template_info === []) {
            return;     // the page reports ERROR_NO_BOOTSTRAP_TEMPLATES
        }

        $this->setSelectedTemplate();
    }

    /**
     * Returns the configuration_group_id associate with the Bootstrap Colors
     * configuration settings; null indicates that the configuration group doesn't
     * exist.
     *
     * @since BOOTSTRAP 4.0.0
     */
    public function getGroupId(): ?int
    {
        return $this->groupId;
    }

    /**
     * Returns an associative arrey (keyed on the template's directory
     * name) containing Zen Cart's gathered information for all bootstrap
     * templates installed via the Plugin Manager.
     *
     * @since BOOTSTRAP 4.0.0
     */
    public function getBootstrapTemplates(): array
    {
        return $this->bootstrapTemplates;
    }

    /**
     * Returns the currently-selected template directory.
     *
     * @since BOOTSTRAP 4.0.0
     */
    public function getSelectedTemplate(): string
    {
        return $this->selectedTemplate;
    }

    /**
     * Updates the currently-selected template directory.
     *
     * Byproducts: Also sets the indication as to whether this is
     * a child template and, if so, initializes the child's inherited
     * colors' array.
     *
     * @since BOOTSTRAP 4.0.0
     */
    public function setSelectedTemplate(?string $template = null): string
    {
        global $template_dir;

        $selected_template = ($template === null) ? ($_SESSION['bs5t_colors_template'] ?? $template_dir) : $template;
        if (!in_array($selected_template, array_keys($this->bootstrapTemplates))) {
            $selected_template = array_keys($this->bootstrapTemplates)[0];
        }

        $this->selectedTemplate = $selected_template;
        $_SESSION['bs5t_colors_template'] = $selected_template;

        $this->setInheritedChildColors();

        return $this->selectedTemplate;
    }

    /**
     * Initializes a child-template's current and inherited colors.
     *
     * @since BOOTSTRAP 4.0.0
     */
    protected function setInheritedChildColors(): void
    {
        $this->inheritedColorValues = [];
        $this->childColorValues = [];
        if ($this->isChildTemplate() === true) {
            $this->childColorValues = $this->getTemplateSpecificColors($this->selectedTemplate);
            $this->inheritedColorValues = $this->getInheritedColors($this->selectedTemplate);
        }
    }

    /**
     * Returns a boolean value indicating whether/not the specified (or
     * currently-selected) template is a child.
     *
     * @since BOOTSTRAP 4.0.0
     */
    protected function isChildTemplate(?string $template = null): bool
    {
        $template ??= $this->selectedTemplate;
        return $this->getParentTemplate($template) !== 'template_default';
    }

    /**
     * Returns the specified template's parent template, using 'template_default'
     * if the template doesn't supply a parent/base.
     *
     * @since BOOTSTRAP 4.0.0
     */
    protected function getParentTemplate(string $template): string
    {
        return $this->bootstrapTemplates[$template]['manifest']['template']['baseTemplate'] ?? 'template_default';
    }

    /**
     * Returns the current value of a specified color-key (null if the key's
     * not found). The value returned depends on whether the currently-selected
     * template is a bootstrap child or parent.
     *
     * @since BOOTSTRAP 4.0.0
     */
    public function getCurrentColorValue(string $key): ?string
    {
        return $this->isChildTemplate() ? ($this->childColorValues[$key] ?? $this->inheritedColorValues[$key] ?? null) : ($this->getBaseColorValues()[$key] ?? null);
    }

    /**
     * Processes a CSV input to update the various colors, returning a
     * numerically-indexed array containing the number of successful and
     * failed updates.
     *
     * @since BOOTSTRAP 4.0.0
     */
    public function updateFromCsv(array $csv_input, string $logfile): array
    {
        // -----
        // Ignore the header line; line numbers in the log count it.
        //
        array_shift($csv_input);
        return $this->applyColors($csv_input, $logfile, 1);
    }

    /**
     * Sets the selected template's colors from a key => color list (a scheme, a CSV upload
     * or a saved backup), returning a numerically-indexed array containing the number of
     * successful and failed updates.
     */
    public function applyColors(array $colors, ?string $logfile = null, int $line_count = 0): array
    {
        $color_keys = $this->getColorKeys();

        $success_count = 0;
        $fail_count = 0;
        $template_specific_colors = [];
        $logfile ??= DIR_FS_LOGS . '/bs5t_colors_' . $this->selectedTemplate . '_' . date('Ymd_His') . '.log';
        foreach ($colors as $key => $value) {
            $line_count++;
            $key = (string)$key;
            $value = (string)$value;

            $key = zen_db_input($key);
            $value = zen_db_input($value);
            if ($this->isValidColorValue($value) === false) {
                $fail_count++;
                error_log("Error in line $line_count: Invalid color value ($value) for key ($key).\n", 3, $logfile);
                continue;
            }

            if (!in_array($key, $color_keys, true)) {
                $fail_count++;
                error_log("Error in line $line_count: No matching key ($key).\n", 3, $logfile);
                continue;
            }

            if ($this->isChildTemplate() === true) {
                if (($this->inheritedColorValues[$key] ?? -1) !== $value) {
                    $template_specific_colors[$key] = $value;
                }
                $success_count++;   // set, as the child's own color or by inheriting it
                continue;
            }

            $this->db->Execute(
                "UPDATE " . TABLE_CONFIGURATION . "
                    SET configuration_value = '$value',
                        last_modified = now()
                  WHERE configuration_group_id = {$this->groupId}
                    AND configuration_key = '$key'
                  LIMIT 1"
            );
            // -----
            // The key was checked against the color keys above, so 0 affected rows means the
            // value was already set (MySQL counts only changed rows) -- not a failure.
            $success_count++;
        }

        if ($this->isChildTemplate() === true) {
            $this->templateSelect->updateTemplateSettingsForKeys($this->selectedTemplate, $template_specific_colors, $this->getColorKeys());
        }

        return [$success_count, $fail_count];
    }

    /**
     * Returns the name of the color scheme the selected template's colors match exactly,
     * or null when they match none (the store owner has changed some).
     */
    public function getMatchingScheme(): ?string
    {
        foreach (Bs5tColorSchemes::SCHEMES as $name => $scheme) {
            $matches = true;
            foreach ($scheme as $key => $color) {
                if (strtolower((string)$this->getCurrentColorValue($key)) !== $color) {
                    $matches = false;
                    break;
                }
            }
            if ($matches === true) {
                return $name;
            }
        }
        return null;
    }

    /**
     * Writes the selected template's colors as CSV (the layout Upload CSV reads back).
     */
    public function writeCsv($handle): void
    {
        fputcsv($handle, [self::csvHeader('KEY'), self::csvHeader('VALUE'), self::csvHeader('TITLE'), self::csvHeader('DEFAULT')], ',', '"', '');

        $configuration = $this->db->Execute(
            "SELECT configuration_key, configuration_title, configuration_description
               FROM " . TABLE_CONFIGURATION . "
              WHERE configuration_group_id = {$this->groupId}
              ORDER BY sort_order"
        );
        foreach ($configuration as $item) {
            // -----
            // Grab the default value from the color's description, e.g. #ffffff.
            //
            preg_match('/.*(#[0-9a-fA-F]{6})\./', $item['configuration_description'], $matches);
            $default_color = $matches[1] ?? 'not found';

            fputcsv($handle, [$item['configuration_key'], (string)$this->getCurrentColorValue($item['configuration_key']), $item['configuration_title'], $default_color], ',', '"', '');
        }
    }

    /**
     * A CSV column heading: the colors tool's language text (CSV_HEADER_KEY ...), or its English
     * value on pages that don't load that file -- the Pro add-on's Color Editor saves backups too.
     */
    protected static function csvHeader(string $name): string
    {
        $fallback = ['KEY' => 'Key', 'VALUE' => 'Value', 'TITLE' => 'Title', 'DEFAULT' => 'Default'];
        return \defined('CSV_HEADER_' . $name) ? (string)\constant('CSV_HEADER_' . $name) : $fallback[$name];
    }

    /**
     * Reads a colors CSV, returning [key => color list, number of malformed lines]. An
     * entry for the header line is kept first, as updateFromCsv() expects.
     */
    public function readCsv(string $filename, string $logfile): array
    {
        $color_list = [];
        $fail_count = 0;
        $line_count = 0;
        if (($handle = fopen($filename, 'r')) === false) {
            return [[], 0];
        }
        while (($data = fgetcsv($handle, 1000, ',', '"', '')) !== false) {
            $line_count++;
            if (count($data) < 2) {
                error_log('Insufficient columns in line ' . $line_count . "\n", 3, $logfile);
                $fail_count++;
                continue;
            }
            if ($line_count === 1 && ($data[0] !== self::csvHeader('KEY') || $data[1] !== self::csvHeader('VALUE'))) {
                error_log('Incorrect column headers in line ' . $line_count . "\n", 3, $logfile);
                $fail_count++;
                continue;
            }
            $color_list[$data[0]] = $data[1];
        }
        fclose($handle);
        return [$color_list, $fail_count];
    }

    // -----
    // Saved colors: before a scheme is loaded or saved colors are restored, the colors in
    // place are written to the admin's backups folder (which core's .htaccess closes to the
    // web) as bs5t_colors_{template}_{Ymd_His}_before_{scheme|restore}.csv.
    //
    protected const BACKUP_PATTERN = '/^bs5t_colors_(.+)_(\d{8}_\d{6})_before_([a-z]+)\.csv$/';

    /**
     * Saves the selected template's current colors, returning the backup's file name, or
     * null when it could not be written (the caller then changes nothing).
     */
    public function backupColors(string $before): ?string
    {
        $filename = 'bs5t_colors_' . $this->selectedTemplate . '_' . date('Ymd_His') . '_before_' . $before . '.csv';
        if (preg_match(self::BACKUP_PATTERN, $filename) !== 1) {
            return null;
        }
        // 'x': never overwrite an earlier backup.
        $handle = @fopen(DIR_FS_BACKUP . $filename, 'x');
        if ($handle === false) {
            return null;
        }
        try {
            $this->writeCsv($handle);
        } catch (\Throwable $e) {
            // Never leave a half-written file to be listed (and restored) as saved colors.
            fclose($handle);
            @unlink(DIR_FS_BACKUP . $filename);
            throw $e;
        }
        if (fclose($handle) && filesize(DIR_FS_BACKUP . $filename) > 0) {
            return $filename;
        }
        @unlink(DIR_FS_BACKUP . $filename);
        return null;
    }

    /**
     * Returns the selected template's saved colors, newest first, as
     * [filename => ['saved' => timestamp, 'before' => scheme name or 'restore']].
     */
    public function getBackups(): array
    {
        $backups = [];
        foreach (glob(DIR_FS_BACKUP . 'bs5t_colors_*.csv') ?: [] as $path) {
            $filename = basename($path);
            if (preg_match(self::BACKUP_PATTERN, $filename, $m) !== 1 || $m[1] !== $this->selectedTemplate) {
                continue;
            }
            $saved = \DateTime::createFromFormat('Ymd_His', $m[2]);
            $backups[$filename] = ['saved' => ($saved === false) ? 0 : $saved->getTimestamp(), 'before' => $m[3]];
        }
        uasort($backups, static fn(array $a, array $b): int => $b['saved'] <=> $a['saved']);
        return $backups;
    }

    /**
     * Returns the full path of one of the selected template's saved colors, or null if the
     * name isn't one (so a posted name can never reach outside the backups folder).
     */
    public function getBackupPath(string $filename): ?string
    {
        return isset($this->getBackups()[$filename]) ? DIR_FS_BACKUP . $filename : null;
    }

    /**
     * Processes a form's submittal to update the various colors, returning a
     * numerically-indexed array containing the number of successful and
     * failed updates.
     *
     * @since BOOTSTRAP 4.0.0
     */
    public function updateFromForm(array $colors, array $original): array
    {
        $update_count = 0;
        $error_count = 0;
        $template_specific_colors = [];
        foreach ($colors as $cID => $color) {
            if ($this->isValidColorValue($color) === false) {
                $error_count++;
                continue;
            }

            $cID = (int)$cID;
            $color = zen_db_prepare_input($color);

            if ($this->isChildTemplate() === true) {
                $key = $this->getKeyFromCid($cID);
                if ($key === '') {
                    $error_count++;
                    continue;
                }
                if (($this->inheritedColorValues[$key] ?? -1) !== $color) {
                    $update_count++;
                    $template_specific_colors[$key] = $color;
                }
                continue;
            }

            // -----
            // No change, continue on ...
            //
            if (($original[$cID] ?? -1) === $color) {
                continue;
            }

            // -----
            // Otherwise, the color is updated and the updated-count incremented.
            //
            $this->db->Execute(
                "UPDATE " . TABLE_CONFIGURATION . "
                    SET configuration_value = '" . zen_db_input($color) . "',
                        last_modified = now()
                  WHERE configuration_id = $cID
                    AND configuration_group_id = {$this->groupId}
                  LIMIT 1"
            );
            if ($this->db->affectedRows() === 1) {
                $update_count++;
            } else {
                $error_count++;
            }
        }

        if ($this->isChildTemplate() === true) {
            $this->templateSelect->updateTemplateSettingsForKeys($this->selectedTemplate, $template_specific_colors, $this->getColorKeys());
        }

        return [$update_count, $error_count];
    }

    /**
     * Returns the configuration_key associated with the specified
     * configuration_id; an empty string is returned if the
     * configuration_id isn't found (or associated with the Bootstrap
     * Colors configuration-group).
     *
     * @since BOOTSTRAP 4.0.0
     */
    protected function getKeyFromCid(int $cID): string
    {
        $key_info = $this->db->Execute(
            "SELECT configuration_key
               FROM " . TABLE_CONFIGURATION . "
              WHERE configuration_id = $cID
                AND configuration_group_id = {$this->groupId}
              LIMIT 1"
        );
        return ($key_info->EOF) ? '' : $key_info->fields['configuration_key'];
    }

    /**
     * Validates either Hexadecimal (3, 4, 6, or 8 characters) or RGBA (including standard RGB) color codes.
     *
     * @since BOOTSTRAP 4.0.0
     */
    protected function isValidColorValue(string $color): bool
    {
        $pattern = '/^(?:#([a-f0-9]{3,4}){1,2}|rgba?\(\s*([0-9]{1,3}\s*,\s*){2}[0-9]{1,3}\s*(?:,\s*(?:0|1|0?\.\d+))?\s*\))$/i';
        return (bool)preg_match($pattern, $color);
    }

    /**
     * Retrieves the 'base' (i.e. stored in the database) color values. These are
     * the values recorded for the bootstrap parent template.
     *
     * @since BOOTSTRAP 4.0.0
     */
    protected function getBaseColorValues(): array
    {
        if (isset($this->baseColorValues)) {
            return $this->baseColorValues;
        }

        $this->baseColorValues = [];
        $colors = $this->db->Execute(
            "SELECT configuration_key, configuration_value
               FROM " . TABLE_CONFIGURATION . "
              WHERE configuration_group_id = {$this->groupId}"
        );
        foreach ($colors as $next_color) {
            $this->baseColorValues[$next_color['configuration_key']] = $next_color['configuration_value'];
        }
        return $this->baseColorValues;
    }

    /**
     * Retrieves the configuration keys for the color configuration
     * values; they're the array keys for the base color values.
     *
     * @since BOOTSTRAP 4.0.0
     */
    protected function getColorKeys(): array
    {
        return array_keys($this->getBaseColorValues());
    }

    /**
     * Retrieves the inherited colors for a selected template, checking the template's
     * parent(s) until the 'base' bootstrap template parent is located.
     *
     * @since BOOTSTRAP 4.0.0
     */
    protected function getInheritedColors(string $selected_template): array
    {
        $inherited_colors = [];
        $parent_template = $this->getParentTemplate($selected_template);
        while ($this->isChildTemplate($parent_template) === true) {
            $inherited_colors = array_merge($this->getTemplateSpecificColors($parent_template), $inherited_colors);
            $parent_template = $this->getParentTemplate($parent_template);
        }
        return array_merge($this->getBaseColorValues(), $inherited_colors);
    }

    /**
     * Retrieves the template-specific color settings for a selected template. Those values are
     * saved in the template's `template_settings` array (json_encoded), present in the template's
     * entry in the `template_settings` table ... for 'child' templates **ONLY**.
     *
     * @since BOOTSTRAP 4.0.0
     */
    protected function getTemplateSpecificColors(string $selected_template): array
    {
        if ($this->isChildTemplate($selected_template) === false) {
            return [];
        }

        $this->templateSelect ??= new TemplateSelect();
        $tpl_settings = $this->templateSelect->getTemplateSettings($selected_template);
        if ($tpl_settings === null) {
            return [];
        }

        // -----
        // The template's `$tpl_settings` array might have non-color settings and/or
        // invalid color values.
        //
        // Loop through the Bootstrap Color 'keys' and only gather settings' that
        // are valid color elements.
        //
        $template_specific_colors = [];
        foreach ($this->getColorKeys() as $key) {
            if (isset($tpl_settings[$key]) && $this->isValidColorValue((string)$tpl_settings[$key])) {
                $template_specific_colors[$key] = $tpl_settings[$key];
            }
        }
        return $template_specific_colors;
    }
}

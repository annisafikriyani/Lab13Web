<?php
class Form
{
    private $fields = [];
    private $values = [];
    private $errors = [];
    private $action;
    private $submit;

    public function __construct($action = "", $submit = "Submit Form")
    {
        $this->action = $action;
        $this->submit = $submit;
    }

    // $attr: ["required" => true, "value" => "nilai default"]
    public function addField($name, $label, $type = "text", $options = [], $attr = [])
    {
        $allowed = ["text", "textarea", "select", "radio", "checkbox", "password", "date"];
        if (!in_array($type, $allowed, true)) $type = "text";
        $this->fields[] = [
            "name" => $name, "label" => $label,
            "type" => $type, "options" => $options, "attr" => $attr
        ];
    }

    public function setValues(array $values) { $this->values = $values; }
    public function setErrors(array $errors) { $this->errors = $errors; }

    private function e($value)
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
    }

        public function displayForm()
    {
        echo '<form class="form" action="' . $this->e($this->action) . '" method="POST">';
        foreach ($this->fields as $field) {
            $rawName = $field["name"];
            $name = $this->e($rawName);
            $req = !empty($field["attr"]["required"]) ? ' required' : '';
            $val = $this->values[$rawName] ?? ($field["attr"]["value"] ?? '');

            echo '<div class="form-group"><label class="field-label">' . $this->e($field["label"]) . '</label>';
            switch ($field["type"]) {
                case "textarea":
                    echo '<textarea name="' . $name . '" rows="4"' . $req . '>'
                        . $this->e($val) . '</textarea>';
                    break;
                case "select":
                    echo '<select name="' . $name . '"' . $req . '>';
                    foreach ($field["options"] as $v => $label) {
                        $sel = ((string)$v === (string)$val) ? ' selected' : '';
                        echo '<option value="' . $this->e($v) . '"' . $sel . '>'
                            . $this->e($label) . '</option>';
                    }
                    echo '</select>';
                    break;
                case "radio":
                    echo '<div class="choice-group">';
                    foreach ($field["options"] as $v => $label) {
                        $chk = ((string)$v === (string)$val) ? ' checked' : '';
                        echo '<label><input type="radio" name="' . $name
                            . '" value="' . $this->e($v) . '"' . $chk . $req . '> '
                            . $this->e($label) . '</label>';
                    }
                    echo '</div>';
                    break;
                case "checkbox":
                    $checked = is_array($val) ? array_map('strval', $val) : [];
                    echo '<div class="choice-group">';
                    foreach ($field["options"] as $v => $label) {
                        $chk = in_array((string)$v, $checked, true) ? ' checked' : '';
                        echo '<label><input type="checkbox" name="' . $name
                            . '[]" value="' . $this->e($v) . '"' . $chk . '> '
                            . $this->e($label) . '</label>';
                    }
                    echo '</div>';
                    break;
                case "password":
                    echo '<input type="password" name="' . $name . '"' . $req . '>';
                    break;
                case "date":
                    echo '<input type="date" name="' . $name . '" value="'
                        . $this->e($val) . '"' . $req . '>';
                    break;
                default:
                    echo '<input type="text" name="' . $name . '" value="'
                        . $this->e($val) . '"' . $req . '>';
            }
            if (isset($this->errors[$rawName])) {
                echo '<span class="error">' . $this->e($this->errors[$rawName]) . '</span>';
            }
            echo '</div>';
        }
        echo '<div class="form-actions"><button type="submit">'
            . $this->e($this->submit) . '</button></div>';
        echo '</form>';
    }
}
?>
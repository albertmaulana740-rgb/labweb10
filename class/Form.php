<?php
class Form
{
    private $fields = [];
    private $action;
    private $submit;
    private $values = [];
    private $errors = [];

    public function __construct($action = "", $submit = "Submit Form")
    {
        $this->action = $action;
        $this->submit = $submit;
    }

    public function addField($name, $label, $type = "text", $options = [], $required = false)
    {
        $allowed = ["text", "textarea", "select", "radio", "checkbox", "password", "date", "email"];
        if (!in_array($type, $allowed, true)) $type = "text";
        $this->fields[] = [
            "name" => $name, "label" => $label, "type" => $type,
            "options" => $options, "required" => $required
        ];
    }

    // Nilai default / nilai yang dikirim ulang (agar input tidak hilang)
    public function setValues(array $values) { $this->values = $values; }

    // Pesan kesalahan per field: ["nama" => "Wajib diisi"]
    public function setErrors(array $errors) { $this->errors = $errors; }

    private function e($value)
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
    }

    public function displayForm()
    {
        echo '<form action="' . $this->e($this->action) . '" method="POST">';
        echo '<table>';
        foreach ($this->fields as $field) {
            $rawName = $field["name"];
            $name = $this->e($rawName);
            $req  = $field["required"] ? ' required' : '';
            $val  = $this->values[$rawName] ?? "";

            echo '<tr><td><label>' . $this->e($field["label"])
                . ($field["required"] ? ' *' : '') . '</label></td><td>';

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
                    foreach ($field["options"] as $v => $label) {
                        $chk = ((string)$v === (string)$val) ? ' checked' : '';
                        echo '<label><input type="radio" name="' . $name
                            . '" value="' . $this->e($v) . '"' . $chk . $req . '> '
                            . $this->e($label) . '</label> ';
                    }
                    break;

                case "checkbox":
                    $selected = array_map('strval', (array)$val);
                    foreach ($field["options"] as $v => $label) {
                        $chk = in_array((string)$v, $selected, true) ? ' checked' : '';
                        echo '<label><input type="checkbox" name="' . $name
                            . '[]" value="' . $this->e($v) . '"' . $chk . '> '
                            . $this->e($label) . '</label> ';
                    }
                    break;

                case "password":
                    echo '<input type="password" name="' . $name . '"' . $req . '>';
                    break;

                case "date":
                case "email":
                    echo '<input type="' . $field["type"] . '" name="' . $name
                        . '" value="' . $this->e($val) . '"' . $req . '>';
                    break;

                default:
                    echo '<input type="text" name="' . $name
                        . '" value="' . $this->e($val) . '"' . $req . '>';
            }

            if (isset($this->errors[$rawName])) {
                echo '<br><small style="color:#c0392b">' . $this->e($this->errors[$rawName]) . '</small>';
            }
            echo '</td></tr>';
        }
        echo '<tr><td colspan="2"><button type="submit">'
            . $this->e($this->submit) . '</button></td></tr>';
        echo '</table></form>';
    }
}

<?php
class Form
{
    private $fields = [];
    private $action;
    private $submit;

    public function __construct($action = "", $submit = "Submit Form")
    {
        $this->action = $action;
        $this->submit = $submit;
    }

    public function addField(
        $name,
        $label,
        $type = "text",
        $options = [],
        $required = false,
        $default = null
    ) {
        $allowed = [
            "text",
            "number",
            "email",
            "password",
            "date",
            "textarea",
            "select",
            "radio",
            "checkbox"
        ];

        if (!in_array($type, $allowed, true)) {
            $type = "text";
        }

        $this->fields[] = [
            "name"     => $name,
            "label"    => $label,
            "type"     => $type,
            "options"  => is_array($options) ? $options : [],
            "required" => (bool)$required,
            "default"  => $default,
        ];
    }

    public function resetFields()
    {
        $this->fields = [];
    }

    public function getFields()
    {
        return $this->fields;
    }

    private function e($value)
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
    }

    private function formatScalarDefault($default)
    {
        if (is_scalar($default)) {
            return (string)$default;
        }
        return "";
    }

    public function displayForm()
    {
        echo '<form action="' . $this->e($this->action) . '" method="POST">';
        echo '<table>';

        foreach ($this->fields as $field) {
            $name     = $this->e($field["name"]);
            $label    = $this->e($field["label"]);
            $type     = $field["type"];
            $options  = $field["options"];
            $required = $field["required"] ? ' required' : '';
            $default  = $field["default"];

            echo '<tr>';
            echo '<td><label for="' . $name . '">' . $label . '</label></td>';
            echo '<td>';

            switch ($type) {
                case "textarea":
                    $val = $this->e($this->formatScalarDefault($default));
                    echo '<textarea id="' . $name . '" name="' . $name . '" rows="4"' . $required . '>' . $val . '</textarea>';
                    break;

                case "select":
                    $selectedDefault = $this->formatScalarDefault($default);
                    echo '<select id="' . $name . '" name="' . $name . '"' . $required . '>';
                    foreach ($options as $v => $optLabel) {
                        $selected = ($selectedDefault === (string)$v) ? ' selected' : '';
                        echo '<option value="' . $this->e($v) . '"' . $selected . '>' . $this->e($optLabel) . '</option>';
                    }
                    echo '</select>';
                    break;

                case "radio":
                    $checkedDefault = $this->formatScalarDefault($default);
                    foreach ($options as $v => $optLabel) {
                        $checked = ($checkedDefault === (string)$v) ? ' checked' : '';
                        echo '<label style="margin-right:10px;">';
                        echo '<input type="radio" name="' . $name . '" value="' . $this->e($v) . '"' . $checked . $required . '> ';
                        echo $this->e($optLabel);
                        echo '</label>';
                    }
                    break;

                case "checkbox":
                    $selectedValues = is_array($default) ? array_map("strval", $default) : [];
                    foreach ($options as $v => $optLabel) {
                        $checked = in_array((string)$v, $selectedValues, true) ? ' checked' : '';
                        echo '<label style="margin-right:10px;">';
                        echo '<input type="checkbox" name="' . $name . '[]" value="' . $this->e($v) . '"' . $checked . '>';
                        echo $this->e($optLabel);
                        echo '</label>';
                    }
                    break;

                case "number":
                    $scalarVal = $this->formatScalarDefault($default);
                    $valAttr = ($scalarVal !== "") ? ' value="' . $this->e($scalarVal) . '"' : '';
                    echo '<input type="number" step="any" id="' . $name . '" name="' . $name . '"' . $valAttr . $required . '>';
                    break;

                case "email":
                    $scalarVal = $this->formatScalarDefault($default);
                    $valAttr = ($scalarVal !== "") ? ' value="' . $this->e($scalarVal) . '"' : '';
                    echo '<input type="email" id="' . $name . '" name="' . $name . '"' . $valAttr . $required . '>';
                    break;

                case "password":
                    $scalarVal = $this->formatScalarDefault($default);
                    $valAttr = ($scalarVal !== "") ? ' value="' . $this->e($scalarVal) . '"' : '';
                    echo '<input type="password" id="' . $name . '" name="' . $name . '"' . $valAttr . $required . '>';
                    break;

                case "date":
                    $scalarVal = $this->formatScalarDefault($default);
                    $valAttr = ($scalarVal !== "") ? ' value="' . $this->e($scalarVal) . '"' : '';
                    echo '<input type="date" id="' . $name . '" name="' . $name . '"' . $valAttr . $required . '>';
                    break;

                default:
                    $scalarVal = $this->formatScalarDefault($default);
                    $valAttr = ($scalarVal !== "") ? ' value="' . $this->e($scalarVal) . '"' : '';
                    echo '<input type="text" id="' . $name . '" name="' . $name . '"' . $valAttr . $required . '>';
                    break;
            }

            echo '</td>';
            echo '</tr>';
        }

        echo '<tr><td colspan="2"><button type="submit">' . $this->e($this->submit) . '</button></td></tr>';
        echo '</table>';
        echo '</form>';
    }
}
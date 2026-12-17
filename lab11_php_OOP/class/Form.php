<?php
class Form
{
    private array $fields = [];
    private string $action;
    private string $submit;
    private array $values = [];

    public function __construct(string $action = "", string $submit = "Submit", array $values = [])
    {
        $this->action = $action;
        $this->submit = $submit;
        $this->values = $values;
    }

    public function addField(string $name, string $label, string $type = "text", array $options = [], array $attributes = [])
    {
        $allowed = ["text", "textarea", "select", "radio", "checkbox", "password", "date", "number", "email", "file"];
        if (!in_array($type, $allowed, true)) {
            $type = "text";
        }
        $this->fields[] = [
            "name" => $name,
            "label" => $label,
            "type" => $type,
            "options" => $options,
            "attributes" => $attributes
        ];
    }

    private function e($value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, "UTF-8");
    }

    public function displayForm(): void
    {
        echo '<form action="' . $this->e($this->action) . '" method="POST" enctype="multipart/form-data">';
        echo '<table>';
        foreach ($this->fields as $field) {
            $name = $this->e($field["name"]);
            echo '<tr><td><label for="' . $name . '">' . $this->e($field["label"]) . '</label></td><td>';
            $value = $this->values[$field["name"]] ?? "";
            $required = !empty($field["attributes"]["required"]) ? ' required' : '';
            $extra = '';
            foreach (($field["attributes"] ?? []) as $key => $attributeValue) {
                if ($key === "required") {
                    continue;
                }
                $extra .= ' ' . $this->e($key) . '="' . $this->e($attributeValue) . '"';
            }

            switch ($field["type"]) {
                case "textarea":
                    echo '<textarea id="' . $name . '" name="' . $name . '" rows="5"' . $required . $extra . '>' . $this->e($value) . '</textarea>';
                    break;
                case "select":
                    echo '<select id="' . $name . '" name="' . $name . '"' . $required . $extra . '>';
                    foreach ($field["options"] as $optionValue => $label) {
                        $selected = ((string) $value === (string) $optionValue) ? " selected" : "";
                        echo '<option value="' . $this->e($optionValue) . '"' . $selected . '>' . $this->e($label) . '</option>';
                    }
                    echo '</select>';
                    break;
                case "radio":
                    foreach ($field["options"] as $optionValue => $label) {
                        $checked = ((string) $value === (string) $optionValue) ? " checked" : "";
                        echo '<label><input type="radio" id="' . $name . '" name="' . $name
                            . '" value="' . $this->e($optionValue) . '"' . $checked . $required . '> '
                            . $this->e($label) . '</label> ';
                    }
                    break;
                case "checkbox":
                    $selectedValues = is_array($value) ? $value : [];
                    foreach ($field["options"] as $optionValue => $label) {
                        $checked = in_array((string) $optionValue, array_map("strval", $selectedValues), true) ? " checked" : "";
                        echo '<label><input type="checkbox" name="' . $name
                            . '[]" value="' . $this->e($optionValue) . '"' . $checked . '> '
                            . $this->e($label) . '</label> ';
                    }
                    break;
                case "file":
                    echo '<input type="file" id="' . $name . '" name="' . $name . '"' . $required . $extra . '>';
                    break;
                default:
                    echo '<input type="' . $this->e($field["type"]) . '" id="' . $name . '" name="' . $name
                        . '" value="' . $this->e($value) . '"' . $required . $extra . '>';
            }
            echo '</td></tr>';
        }
        echo '<tr><td></td><td><button type="submit">' . $this->e($this->submit) . '</button></td></tr>';
        echo '</table></form>';
    }
}

<?php

echo $this->data['name'], '|';
$failure = $this->data['failure'];

try {
    $this->render('failure', ['name' => 'child', 'failure' => $failure]);
} catch (RuntimeException $caught) {
    if ($caught !== $failure) {
        throw $caught;
    }
}

echo $this->data['name'];

<?php

echo $this->data['name'], '|';
echo $this->render('child', ['name' => 'child']);
echo '|', $this->data['name'];

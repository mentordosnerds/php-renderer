<?php

echo $this->data['name'], '|';
echo $this->render('grandchild', ['name' => 'grandchild']);
echo '|', $this->data['name'];

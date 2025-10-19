<?php

use PhpSPA\Component;

$homePage = new Component(function() {
   return <<<HTML
      <h1>Hello, World! This is our first page</h1>
      <p>Here is our brand new Button:</p>
      <Button />
   HTML;
});

return $homePage;
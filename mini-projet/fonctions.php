<?php
    function e(string $string): string
    {
        return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
    }

    function redirect(string $link): void
    {
        header("Localisation: " .$link);
        exit;
    }
?>
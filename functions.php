<?php
function formatName($name) {
    return ucwords(strtolower(trim($name)));
}

function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

function generateGrade() {
    return rand(75, 100);
}

function calculateAverage($grades) {
    return count($grades) ? round(array_sum($grades) / count($grades), 2) : 0;
}
?>

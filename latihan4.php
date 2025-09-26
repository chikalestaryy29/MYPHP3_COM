<?php
$tidakpunyaTali = true;
$punyaPelampung = true;

if ($tidakpunyaTali) {
    if ($punyaPelampung) {
        echo "Violet bisa menyeberangi jembatan.";
    } else {
        echo "Violet tidak bisa menyeberangi jembatan karena tidak punya pelampung.";
    }
} else {
    echo "Violet tidak bisa menyeberangi jembatan karena tidak punya tali.";
}
?>
<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$student = App\Models\Student::first();
if ($student) {
    echo "user_id value : " . $student->user_id . "\n";
    echo "user_id type  : " . gettype($student->user_id) . "\n";
    echo "Auth::id type : integer (always)\n";
    $fakeAuthId = (int)$student->user_id;
    echo "Strict  (!==) : " . var_export($student->user_id !== $fakeAuthId, true) . "\n";
    echo "Loose   (!=)  : " . var_export($student->user_id != $fakeAuthId, true) . "\n";
} else {
    echo "Tidak ada data siswa di database.\n";
}

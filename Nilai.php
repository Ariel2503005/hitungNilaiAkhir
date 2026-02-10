<?php
header("Content-Type: application/json");

function hitungNilaiAkhir($tugas, $uts, $uas) {
    $nilaiAkhir = ($tugas * 0.3) + ($uts * 0.3) + ($uas * 0.4);
    $keterangan = ($nilaiAkhir >= 70) ? "Lulus" : "Tidak Lulus";

    return [
        "nilai_akhir" => round($nilaiAkhir, 2),
        "keterangan" => $keterangan
    ];
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $data = json_decode(file_get_contents("php://input"), true);

    if (!isset($data["tugas"], $data["uts"], $data["uas"])) {
        echo json_encode([
            "error" => "Data tugas, uts, dan uas wajib diisi"
        ]);
        exit;
    }

    $tugas = $data["tugas"];
    $uts   = $data["uts"];
    $uas   = $data["uas"];

    $hasil = hitungNilaiAkhir($tugas, $uts, $uas);
    echo json_encode($hasil);

} else {
    echo json_encode([
        "error" => "Gunakan metode POST"
    ]);
}
?>

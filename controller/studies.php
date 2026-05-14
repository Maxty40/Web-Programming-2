<?php
include_once '../koneksi.php';
include_once '../models/Studies.php';

$id = $_POST['idx'] ?? $_POST['id'] ?? '';
$name = $_POST['name'] ?? '';
$level = $_POST['level'] ?? '';
$information = $_POST['information'] ?? '';
$graduate = $_POST['graduate'] ?? '';

$upload_dir = '../img/';

$foto = $_FILES['foto']['name'] ?? '';

$tmp = $_FILES['foto']['tmp_name'] ?? '';

$button = $_POST['button'] ?? '';

$obj = new Studies();

switch ($button) {
    case 'save':
        if (!empty($foto)) {
            move_uploaded_file($tmp, $upload_dir . $foto);
        }

        $data_save = [$name, $level, $information, $graduate, $foto];
        $obj->save($data_save);
        break;

    case 'update':
        $old_study = $obj->getStudies($id);
        $current_foto = $old_study['School_Image'];


        if (!empty($foto)) {
            move_uploaded_file($tmp, $upload_dir . $foto);
        } else {
            $foto = $current_foto;
        }

        $data_update = [$id, $name, $level, $information, $graduate, $foto, $id];
        $obj->update($data_update);
        break;

    case 'delete':
        $obj->delete($id);
        break;

    default:
        header('location: ../index.php?hal=study_list');
        break;
}

// Redirect back to the studies page
header('Location: ../index.php?hal=study_list');
exit;

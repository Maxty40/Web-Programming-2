<?php
$obj_level = new Levels();
$rs_level = $obj_level->index();

$id = $_GET['id'] ?? null;
$obj_studies = new Studies();
if (!empty($id)) {
    $row = $obj_studies->getStudies($id);
} else {
    $row = [];
}

function val($row, $key)
{
    return isset($row[$key]) ? $row[$key] : '';
}
?>

<div class="container px-5 my-5">
    <h3>Add / Change Studies</h3>

    <form method="POST" action="controller/studies.php" enctype="multipart/form-data">
        <input type="hidden" name="idx" value="<?= val($row, 'ID_Studies') ?>">

        <div class="form-floating mb-3">
            <input class="form-control" name="name" id="studiesName" type="text" value="<?= val($row, 'Studies_Name') ?>" placeholder="Name" required />
            <label for="studiesName">Name</label>
        </div>

        <div class="form-floating mb-3">
            <select class="form-select" name="level" id="level" aria-label="Level Select" required>
                <option value="">Select Level</option>
                <?php
                foreach ($rs_level as $lvl) {
                    $selected = (val($row, 'ID_Level') == $lvl['ID_Level']) ? 'selected' : '';
                ?>
                    <option value="<?= $lvl['ID_Level'] ?>" <?= $selected ?>><?= $lvl['Level_Name'] ?></option>
                <?php
                }
                ?>
            </select>
            <label for="level">Level</label>
        </div>

        <div class="form-floating mb-3">
            <input class="form-control" name="information" id="information" type="text" value="<?= val($row, 'Information') ?>" placeholder="Information" />
            <label for="information">Information</label>
        </div>

        <div class="form-floating mb-3">
            <input class="form-control" name="graduate" id="graduate" type="text" value="<?= val($row, 'Graduation_Year') ?>" placeholder="Graduate" required />
            <label for="graduate">Graduate</label>
        </div>

        <div class="form-floating mb-3">
            <input class="form-control" name="foto" id="foto" type="file" placeholder="Foto" />
            <label for="foto">Foto</label>
        </div>

        <div class="text-center">
            <!-- PERBAIKAN: Value tombol dibuat dinamis -->
            <?php
            $tombol = empty($id) ? 'save' : 'update';
            ?>
            <button class="btn btn-primary" name="button" type="submit" value="<?= $tombol ?>">
                Save
            </button>
            <a href="index.php?hal=study_list" class="btn btn-info">
                Back
            </a>
        </div>
    </form>
</div>
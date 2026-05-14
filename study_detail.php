<?php
$id = $_REQUEST['id'];
$model = new Studies();
$rs = $model->getStudies($id);
?>

<div class="card mb-3">
    <div class="row g-0">
        <div class="col-md-4">
            <?php
            // PERBAIKAN: Sesuaikan dengan nama kolom di database (School_Image)
            if (!empty($rs['School_Image'])) {
            ?>
                <img src="img/<?= $rs['School_Image'] ?>" class="card-img-top" alt="...">
            <?php
            } else {
            ?>
                <img src="img/no_image.png" class="card-img-top" alt="...">
            <?php
            }
            ?>
        </div>
        <div class="col-md-8">
            <div class="card-body">
                <h5 class="card-title"><?= $rs['Studies_Name'] ?></h5>
                <p class="card-text">
                    Studies Name: <?= $rs['Studies_Name'] ?><br>
                    Level: <?= $rs['Level'] ?><br>
                    Information: <?= $rs['Information'] ?><br>
                    Graduation Year: <?= $rs['Graduation_Year'] ?>
                </p>
                <p class="card-text">
                    <a href="index.php?hal=study_list" class="btn btn-info">
                        Back
                    </a>
                </p>
            </div>
        </div>
    </div>
</div>
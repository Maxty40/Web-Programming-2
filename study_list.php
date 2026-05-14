<?php
if (isset($_SESSION['USER'])) {
    $ar_judul = ['No', 'Name', 'Information', 'Level', 'Graduate', 'School Image', 'Action'];
} else {
    $ar_judul = ['No', 'Name', 'Information', 'Level', 'Graduate', 'School Image'];
}

$obj = new Studies();
$data = $obj->index();
?>

<h3>Studies List</h3>

<?php if (isset($_SESSION['USER'])) { ?>
    <a href="index.php?hal=study_form" class="btn btn-primary">Add Studies</a>
<?php } ?>

<table class="table table-striped">
    <thead>
        <tr>
            <?php
            foreach ($ar_judul as $jdl) {
                echo '<th>' . $jdl . '</th>';
            }
            ?>
        </tr>
    </thead>
    <tbody>
        <?php
        $no = 1;
        foreach ($data as $row) {
        ?>
            <tr>
                <td><?= $no ?></td>
                <td><?= $row['Studies_Name'] ?></td>
                <td><?= $row['Information'] ?></td>
                <td><?= $row['Level'] ?></td>
                <td><?= $row['Graduation_Year'] ?></td>
                <td><?php if (!empty($row['School_Image'])): ?>
                        <img src="img/<?= $row['School_Image'] ?>" alt="<?= $row['Studies_Name'] ?>" style="max-height: 50px; border-radius: 5px;">
                    <?php else: ?>
                        <small class="text-muted">No Image</small>
                    <?php endif; ?>
                </td>
                <?php if (isset($_SESSION['USER'])) { ?>
                    <td>
                        <form method="POST" action="controller/studies.php">
                            <input type="hidden" name="id" value="<?= $row['ID_Studies'] ?>">

                            <a href="index.php?hal=study_detail&id=<?= $row['ID_Studies'] ?>" title="Studies Detail" class="btn btn-info btn-sm">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="index.php?hal=study_form&id=<?= $row['ID_Studies'] ?>" title="Change Studies" class="btn btn-warning btn-sm">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <?php if ($_SESSION['USER']['Role'] == 'Admin') { ?>
                                <button type="submit" title="Delete Studies" class="btn btn-danger btn-sm" name="button" value="delete" onclick="return confirm('Are you sure you want to delete?')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            <?php } ?>
                        </form>
                    </td>
                <?php } ?>
            </tr>
        <?php
            $no++;
        }
        ?>
    </tbody>
</table>
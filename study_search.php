<?php
$ar_judul = ['No', 'Name', 'Information', 'Level', 'Graduate', 'School Image'];
$obj_search = new Studies();
$keyword = $_GET['keyword'] ?? '';
$rs = $obj_search->search($keyword);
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
        foreach ($rs as $row) {
        ?>
            <tr>
                <td><?= $no ?></td>
                <td><?= $row['Studies_Name'] ?></td>
                <td><?= $row['Information'] ?></td>
                <td><?= $row['Level'] ?></td>
                <td><?= $row['Graduation_Year'] ?></td>
                <td><?= $row['School_Image'] ?></td>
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
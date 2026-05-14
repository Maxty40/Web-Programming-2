<?php
$obj = new Levels();
$data = $obj->index();

$ar_judul = ['No', 'Tingkat Studi']
?>

<h3>Levels List</h3>
<?php if (isset($_SESSION['USER'])) { ?>
    <a href="index.php?hal=levels_form" class="btn btn-primary">
        Add
    </a>
<?php } ?>

<br /><br />
<table class="table table-bordered">
    <thead>
        <tr>
            <?php
            foreach ($ar_judul as $jdl) {
                echo "<th>$jdl</th>";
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
                <td><?= $row['Level_Name'] ?></td>
            </tr>
        <?php
            $no++;
        }
        ?>
    </tbody>
</table>
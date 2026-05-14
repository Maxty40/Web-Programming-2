<div class="container px-5 my-5">
    <h3>Levels Form</h3>

    <form method="POST" action="controller/levels.php">

        <div class="form-floating mb-3">
            <input class="form-control" name="nama" id="levelsName" type="text" placeholder="Level Name" required />
            <label for="levelsName">Level Name</label>
        </div>

        <div class="text-center">
            <button class="btn btn-primary" name="process" type="submit" value="simpan">
                Save
            </button>
            <a href="index.php?hal=levels_list" class="btn btn-info">
                Back
            </a>
        </div>

    </form>
</div>
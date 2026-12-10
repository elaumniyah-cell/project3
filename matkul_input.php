<h2 class="fw-bold mb-3">Input Mata Kuliah</h2>
<div class="row">
    <div class="col-md-6">

        <div class="card">
            <div class="card-body">

                <form action="matkul_proses.php?action=store" method="post">
                    <div class="mb-3">
                        <label for="matkul_kode" class="form-label">Kode</label>
                        <input type="text" class="form-control" name="matkul_kode" placeholder="Kode" required>
                    </div>
                    <div class="mb-3">
                        <label for="matkul_nama" class="form-label">Nama</label>
                        <input type="text" class="form-control" name="matkul_nama" placeholder="Nama" required>
                    </div>
                    <div class="mb-3">
                        <label for="matkul_sks" class="form-label">SKS</label>
                        <input type="number" class="form-control" name="matkul_sks" placeholder="SKS" required>
                    </div>
                    <div class="mb-3">
                        <label for="matkul_semester" class="form-label">Semester</label>
                        <input type="number" class="form-control" name="matkul_semester" placeholder="Semester" required>
                    </div>
                    <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
                    <a href="index.php?page=matkul" class="btn btn-secondary">Batal</a>
                </form>

            </div>
        </div>

    </div>
</div>
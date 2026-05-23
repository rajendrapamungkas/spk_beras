<h1>Tambah Data Beras</h1>

<form action="/rice/store" method="POST">
    @csrf

    <input type="text" name="lot_number" placeholder="LOT"><br><br>

    <input type="number" name="quantity_koli" placeholder="Koli"><br><br>

    <input type="number" name="lama_simpan" placeholder="Lama Simpan"><br><br>

    <input type="number" name="sisa_masa_simpan" placeholder="Sisa Masa Simpan"><br><br>

    <input type="number" name="warna" placeholder="Warna"><br><br>

    <input type="number" name="aroma" placeholder="Aroma"><br><br>

    <input type="number" name="butir_patah" placeholder="Butir Patah"><br><br>

    <input type="date" name="tanggal_masuk"><br><br>

    <input type="date" name="expired_date"><br><br>

    <button type="submit">Simpan</button>
</form>
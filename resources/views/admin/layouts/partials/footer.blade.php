<footer class="main-footer">
    <div class="pull-right hidden-xs">
        <b>Versi</b> {{ AmbilVersi() }}
    </div>
    <strong>Aplikasi <a href="https://github.com/OpenSID/OpenSID" target="_blank">
            <?= config_item('nama_aplikasi') ?></a>, Disesuaikan untuk <?= ucwords(setting('sebutan_desa') . ' ' . $desa['nama_desa']) ?> Oleh <a href="https://www.instagram.com/gemercikbelik/" target="_blank"> Mahasiswa KKN-PPM UGM Periode 2 Tahun 2025</a></strong>
</footer>
// </a>, dikembangkan <a href="<?= config_item('fb_opendesa') ?>" target="_blank">Komunitas <?= config_item('nama_aplikasi') ?></a>
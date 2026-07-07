<footer class="footer">
    <div class="footer-inner">
        <div>
            <h4><i class="fa-solid fa-store"></i> <?= e(get_setting('site_name', 'Lao Shop')) ?></h4>
            <p style="color:rgba(255,255,255,0.75);font-size:0.9rem;">ຮ້ານຄ້າອອນລາຍທີ່ໜ້າເຊື່ອຖື ສະດວກ ແລະ ຄຸ້ມຄ່າ</p>
        </div>
        <div>
            <h4>ຕິດຕາມ</h4>
            <a href="<?= url('public/index.php') ?>">ໜ້າຫຼັກ</a>
            <a href="<?= url('public/index.php') ?>">ສິນຄ້າທັງໝົດ</a>
            <a href="<?= url('public/track.php') ?>">ຕິດຕາມອໍເດີ</a>
        </div>
        <div>
            <h4>ຊ່ວຍເຫຼືອ</h4>
            <a href="#">ຄຳຖາມທີ່ພົບເລື້ອຍ</a>
            <a href="#">ນະໂຍບາຍຂໍ້ມູນສ່ວນຕົວ</a>
            <a href="#">ຂໍ້ກຳນົດການໃຊ້ງານ</a>
        </div>
        <div>
            <h4>ຕິດຕໍ່</h4>
            <a href="mailto:<?= e(get_setting('contact_email')) ?>"><i class="fa-solid fa-envelope"></i> <?= e(get_setting('contact_email')) ?></a>
            <a href="tel:<?= e(get_setting('contact_phone')) ?>"><i class="fa-solid fa-phone"></i> <?= e(get_setting('contact_phone')) ?></a>
        </div>
    </div>
    <div class="footer-bottom">© <?= date('Y') ?> <?= e(get_setting('site_name')) ?>. ສະຫງວນລິຂະສິດ.</div>
</footer>
<script src="<?= url('assets/js/main.js') ?>"></script>
</body>
</html>

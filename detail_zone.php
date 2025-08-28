<?php require "header.php" ?>


<!-- Market Zone Section -->
<div class="container-fluid fruite py-5">
    <div class="container py-5">
        <div class="tab-class text-center">
            <div class="row g-4">
                <div class="col-lg-4 text-start">
                    <h1></h1>ລາຍການໂຊນ
                </div>
            </div>
            <div class="tab-content">
                <div id="tab-1" class="tab-pane fade show p-0 active">
                    <div class="row g-4">
                        <div class="col-lg-12">
                            <div class="row g-4">
                                <?php
                                $sql = "SELECT * FROM maket_zone";
                                $result = $conn->query($sql);

                                while ($row = $result->fetch_assoc()):
                                    $zone_id = $row['zone_id'];
                                    $zone_name = $row['zone_name'];
                                    $img = $row['images'];
                                    $size = $row['sizes'];
                                    $status = $row['statuss'];
                                     $rental_price = $row['rental_price'];
                                ?>
                                <div class="col-md-6 col-lg-4 col-xl-3">
                                    <div class="rounded position-relative fruite-item">
                                        <div class="fruite-img">
                                            <img src="img/<?= htmlspecialchars($img) ?>" class="img-fluid w-100 rounded-top" alt="">
                                        </div>
                                        <div class="text-white bg-secondary px-3 py-1 rounded position-absolute" style="top: 10px; left: 10px;">
                                            <?= htmlspecialchars($status) ?>
                                        </div>
                                        <div class="p-4 border border-secondary border-top-0 rounded-bottom">
                                            <h4><?= htmlspecialchars($zone_name) ?></h4>
                                            <p>ຂະໜາດພື້ນທີ່: <?= htmlspecialchars($size) ?> m²</p>
                                             <p>ລາຄາເຊົ່າ: <?= number_format($rental_price) ?> ກີບ / ເດືອນ</p>
                                            <div class="d-flex justify-content-between flex-lg-wrap">
                                                <a href="zone_detail.php?zone_id=<?= $zone_id ?>" class="btn border border-secondary rounded-pill px-3 text-primary">
                                                    <i class="fa fa-shopping-bag me-2 text-primary"></i> ກົດເບີ່ງລາຍລະອຽດ
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php endwhile; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>      
    </div>
</div>
<?php require "footer.php"?>
<!-- Footer -->
<div class="container-fluid copyright bg-dark py-4">
    <div class="container text-white text-center">
        &copy; <?= date("Y") ?> Your Site Name. All rights reserved.
    </div>
</div>

<!-- Scripts -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="lib/easing/easing.min.js"></script>
<script src="lib/waypoints/waypoints.min.js"></script>
<script src="lib/lightbox/js/lightbox.min.js"></script>
<script src="lib/owlcarousel/owl.carousel.min.js"></script>
<script src="js/main.js"></script>

</body>
</html>
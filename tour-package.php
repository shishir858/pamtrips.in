<?php include "includes/header.php"; ?>
<?php
$slug = isset($_GET['package']) ? $_GET['package'] : '';
$tour = null;
if ($slug && isset($services['tours']) && is_array($services['tours'])) {
    foreach ($services['tours'] as $t) {
        if (isset($t['slug']) && $t['slug'] === $slug) { $tour = $t; break; }
    }
}
$title = $tour ? $tour['title'] : 'Tour Not Found';
$desc = $tour ? $tour['description'] : 'We could not find the requested tour.';
$duration = $tour && isset($tour['duration']) ? $tour['duration'] : '';
$highlights = $tour && isset($tour['highlights']) && is_array($tour['highlights']) ? $tour['highlights'] : [];
$itinerary = $tour && isset($tour['itinerary']) && is_array($tour['itinerary']) ? $tour['itinerary'] : [];
$images = [];
if ($tour && isset($tour['images']) && is_array($tour['images'])) { foreach ($tour['images'] as $im) { if (isset($im['image']) && $im['image']) { $images[] = $im['image']; } } }
$hero = count($images) ? $images[0] : 'img/trip-details/traip-details-1.jpg';
?>

<div class="tr-trip-details-area pt-110 pb-110">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="tr-trip-details-left">
                    <div class="tr-trip-details-thumb">
                        <img src="<?php echo htmlspecialchars($hero, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?>">
                    </div>
                    <div class="tr-trip-details-content mb-35">
                        <h4 class="tr-section-title mb-20"><?php echo htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?></h4>
                        <p><?php echo htmlspecialchars($desc, ENT_QUOTES, 'UTF-8'); ?></p>
                        <?php if ($duration) { ?>
                        <div class="tr-trip-duration d-flex align-items-center mt-15">
                            <span><i class="fa-sharp fa-light fa-clock"></i>Duration:</span>
                            <p class="ml-10"><?php echo htmlspecialchars($duration, ENT_QUOTES, 'UTF-8'); ?></p>
                        </div>
                        <?php } ?>
                    </div>
                    <?php if (!empty($highlights)) { ?>
                    <div class="tr-about-list p-relative mb-35">
                        <ul>
                            <?php foreach ($highlights as $h) { ?>
                            <li>
                                <div class="tr-about-list-item p-relative">
                                    <span class="tr-about-list-icon"><i class="fa-solid fa-circle-check"></i></span>
                                    <div class="tr-about-list-content"><span><?php echo htmlspecialchars($h, ENT_QUOTES, 'UTF-8'); ?></span></div>
                                </div>
                            </li>
                            <?php } ?>
                        </ul>
                    </div>
                    <?php } ?>
                    <?php if (!empty($itinerary)) { ?>
                    <div class="tr-trip-details-content mb-35">
                        <h4 class="tr-section-title fs-32 mb-20">Itinerary</h4>
                        <div class="tr-about-list p-relative">
                            <ul>
                                <?php foreach ($itinerary as $step) { ?>
                                <li>
                                    <div class="tr-about-list-item p-relative">
                                        <span class="tr-about-list-icon"><i class="fa-solid fa-circle-check"></i></span>
                                        <div class="tr-about-list-content"><span><?php echo htmlspecialchars($step, ENT_QUOTES, 'UTF-8'); ?></span></div>
                                    </div>
                                </li>
                                <?php } ?>
                            </ul>
                        </div>
                    </div>
                    <?php } ?>
                    <?php if (count($images) > 1) { ?>
                    <div class="row">
                        <?php for ($i=1; $i<count($images) && $i<=2; $i++) { ?>
                        <div class="col-md-6">
                            <div class="tr-trip-details-thumb">
                                <img src="<?php echo htmlspecialchars($images[$i], ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?>">
                            </div>
                        </div>
                        <?php } ?>
                    </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include "includes/footer.php"; ?>

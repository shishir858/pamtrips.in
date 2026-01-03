<!-- trip-area-start -->
<div class="tr-trip-area pt-110 pb-50">
    <div class="container">
        <div class="tr-trip-title-wrap mb-60">
            <div class="row align-items-end">
                <div class="col-xl-8 col-lg-6 col-md-6">
                    <div class="tr-trip-title-box">
                        <h3 class="tr-section-title mb-20">Find Popular Trips</h3>
                        <p>Whether you’re looking for places for a vacation. We are here to</p>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-6 col-md-6">
                    <div class="tr-trip-btn text-md-end">
                        <a class="tr-btn" href="trip.html">View More</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">



            <?php if (isset($services['tours']) && is_array($services['tours'])) {
                $d = 0;
                foreach ($services['tours'] as $tour) {
                    $title = isset($tour['title']) ? $tour['title'] : '';
                    $slug = isset($tour['slug']) ? $tour['slug'] : '';
                    $duration = isset($tour['duration']) ? $tour['duration'] : '';
                    $highlights = isset($tour['highlights']) && is_array($tour['highlights']) ? $tour['highlights'] : [];
                    $place = count($highlights) ? $highlights[0] : 'From Delhi';
                    $img = 'img/home-01/trip/trip-1.jpg';
                    if (isset($tour['images']) && is_array($tour['images'])) {
                        foreach ($tour['images'] as $im) {
                            if (isset($im['image']) && $im['image']) {
                                $img = $im['image'];
                                break;
                            }
                        }
                    }
            ?>
                    <div class="col-xl-4 col-lg-4 col-md-6 mb-30 wow itfadeUp" data-wow-duration=".9s" data-wow-delay="<?php echo ($d % 3 === 0 ? '.3s' : ($d % 3 === 1 ? '.5s' : '.7s')); ?>">
                        <div class="tr-trip-item mb-30">
                            <div class="tr-trip-thumb fix">
                                <img src="<?php echo htmlspecialchars($img, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?>" style="width: 100%; height: 300px;">
                            </div>
                            <div class="tr-trip-content">
                                <a href="#" class="tr-trip-location">
                                    <i class="fa-sharp fa-solid fa-location-dot"></i>
                                    <?php echo htmlspecialchars($place, ENT_QUOTES, 'UTF-8'); ?>
                                </a>
                                <h5 class="tr-trip-title"><a class="border-line-black" href="tour-package.php?package=<?php echo urlencode($slug); ?>"><?php echo htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?></a></h5>
                                <div class="tr-trip-ratting">
                                    <span><svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M8.47897 0.900089L9.74116 3.38377L12.5747 3.78365C13.9021 3.97092 14.5089 5.609 13.4856 6.577L11.4503 8.50064L11.9293 11.2112C12.1746 12.5997 10.7009 13.5322 9.5404 12.941L6.99987 11.6451L4.4601 12.9406C3.29789 13.5338 1.82538 12.5981 2.0704 11.2112L2.54941 8.50064L0.514427 6.57727C-0.509589 5.60856 0.099321 3.97084 1.42491 3.78367L4.25869 3.38376L5.5215 0.900089C6.1314 -0.299977 7.86916 -0.300082 8.47897 0.900089Z" fill="currentcolor" />
                                        </svg></span>
                                    <span><svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M8.47897 0.900089L9.74116 3.38377L12.5747 3.78365C13.9021 3.97092 14.5089 5.609 13.4856 6.577L11.4503 8.50064L11.9293 11.2112C12.1746 12.5997 10.7009 13.5322 9.5404 12.941L6.99987 11.6451L4.4601 12.9406C3.29789 13.5338 1.82538 12.5981 2.0704 11.2112L2.54941 8.50064L0.514427 6.57727C-0.509589 5.60856 0.099321 3.97084 1.42491 3.78367L4.25869 3.38376L5.5215 0.900089C6.1314 -0.299977 7.86916 -0.300082 8.47897 0.900089Z" fill="currentcolor" />
                                        </svg></span>
                                    <span><svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M8.47897 0.900089L9.74116 3.38377L12.5747 3.78365C13.9021 3.97092 14.5089 5.609 13.4856 6.577L11.4503 8.50064L11.9293 11.2112C12.1746 12.5997 10.7009 13.5322 9.5404 12.941L6.99987 11.6451L4.4601 12.9406C3.29789 13.5338 1.82538 12.5981 2.0704 11.2112L2.54941 8.50064L0.514427 6.57727C-0.509589 5.60856 0.099321 3.97084 1.42491 3.78367L4.25869 3.38376L5.5215 0.900089C6.1314 -0.299977 7.86916 -0.300082 8.47897 0.900089Z" fill="currentcolor" />
                                        </svg></span>
                                    <span><svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M8.47897 0.900089L9.74116 3.38377L12.5747 3.78365C13.9021 3.97092 14.5089 5.609 13.4856 6.577L11.4503 8.50064L11.9293 11.2112C12.1746 12.5997 10.7009 13.5322 9.5404 12.941L6.99987 11.6451L4.4601 12.9406C3.29789 13.5338 1.82538 12.5981 2.0704 11.2112L2.54941 8.50064L0.514427 6.57727C-0.509589 5.60856 0.099321 3.97084 1.42491 3.78367L4.25869 3.38376L5.5215 0.900089C6.1314 -0.299977 7.86916 -0.300082 8.47897 0.900089Z" fill="currentcolor" />
                                        </svg></span>
                                    <span><svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M8.47897 0.900089L9.74116 3.38377L12.5747 3.78365C13.9021 3.97092 14.5089 5.609 13.4856 6.577L11.4503 8.50064L11.9293 11.2112C12.1746 12.5997 10.7009 13.5322 9.5404 12.941L6.99987 11.6451L4.4601 12.9406C3.29789 13.5338 1.82538 12.5981 2.0704 11.2112L2.54941 8.50064L0.514427 6.57727C-0.509589 5.60856 0.099321 3.97084 1.42491 3.78367L4.25869 3.38376L5.5215 0.900089C6.1314 -0.299977 7.86916 -0.300082 8.47897 0.900089Z" fill="currentcolor" />
                                        </svg></span>
                                    <i>4.8 (500+)</i>
                                </div>
                                <div class="tr-trip-duration d-flex align-items-center">
                                    <span>
                                        <i class="fa-sharp fa-light fa-clock"></i>
                                        Time period:
                                    </span>
                                    <p><?php echo htmlspecialchars($duration, ENT_QUOTES, 'UTF-8'); ?></p>
                                </div>
                                <div class="tr-trip-price d-flex align-items-center justify-content-between">
                                    <a class="tr-trip-link" href="tour-package.php?package=<?php echo urlencode($slug); ?>">See Details<i class="fa-sharp fa-regular fa-arrow-right-long"></i></a>
                                    <span></span>
                                </div>
                            </div>
                        </div>
                    </div>
            <?php $d++;
                }
            } ?>



        </div>
    </div>
</div>
<!-- trip-area-end -->
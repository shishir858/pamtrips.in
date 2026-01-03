     <!-- how to use this -->

     <?php
        //   include "includes/breadcurmb-section.php" 
        //     breadcurmb_img="../img/" 
        //     breadcurmb_title="Trip Details" 
        //     page_name="Service Details";
        ?>

     <!-- breadcurmb-area-start -->
     <div class="tr-breadcurmb-area tr-breadcurmb-bg" data-background="<?php echo isset($breadcurmb_img) ? $breadcurmb_img : 'img/pam/kashmir-dal-lake-shikara-houseboat-mountains-parad.jpg'; ?>">
         <div class="container">
             <div class="row justify-content-center">
                 <div class="col-xl-8">
                     <div class="tr-breadcurmb-content text-center z-index-3">
                         <div class="tr-breadcurmb-title-box">
                             <h3 class="tr-breadcurmb-title"><?php echo isset($breadcurmb_title) ? $breadcurmb_title : 'Trip Details'; ?></h3>
                         </div>
                         <div class="tr-breadcurmb-list-wrap">
                             <div class="tr-breadcurmb-list">
                                 <span><a href="index.php">Home</a></span>
                                 <span class="dvdr"><i class="fa-regular fa-angle-right"></i></span>
                                 <i><?php echo isset($page_name) ? $page_name : 'Service Details'; ?></i>
                             </div>
                         </div>
                     </div>
                 </div>
             </div>
         </div>
     </div>
     <!-- breadcurmb-area-end -->
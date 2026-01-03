
<!-- trip-area-start -->
<div class="tr-trip-area tr-trip-style-2 tr-trip-bg tr-trip-mlr pt-110 pb-50">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="tr-trip-title-box text-center mb-55">
                    <h3 class="tr-section-title mb-20">Find best car for your next tour</h3>
                    <p>Whether you’re looking for places for a vacation. We are here to</p>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xl-12">
                <div class="tr-trip-wrapper">
                    <div class="swiper-container tr-trip-active">
                        <div class="swiper-wrapper">
                            <?php
                            $items = [];
                            if (isset($services['tempos']) && is_array($services['tempos'])) {
                                foreach ($services['tempos'] as $c) { $items[] = $c; }
                            }
                            $normalized = [];
                            $i = 0;
                            foreach ($items as $card) {
                                $title = isset($card['title']) ? $card['title'] : '';
                                $desc = isset($card['description']) ? $card['description'] : '';
                                $type = isset($card['type']) ? $card['type'] : 'car';
                                $vehicle = isset($card['vehicle']) ? $card['vehicle'] : null;
                                $coverage = isset($card['coverage_areas']) ? $card['coverage_areas'] : [];
                                $img = 'img/home-02/trip/trip-2.jpg';
                                if (isset($card['images']) && is_array($card['images'])) {
                                    foreach ($card['images'] as $im) {
                                        if (isset($im['image']) && $im['image']) { $img = $im['image']; break; }
                                    }
                                }
                                $label = 'Taxi';
                                $tt = strtolower($title);
                                if ($type === 'tempo' || strpos($tt, 'tempo traveller') !== false) { $label = 'Tempo Traveller'; }
                                elseif (strpos($tt, 'suv') !== false) { $label = 'SUV'; }
                                elseif (strpos($tt, 'sedan') !== false) { $label = 'Sedan'; }
                                elseif (strpos($tt, 'hatchback') !== false) { $label = 'Hatchback'; }
                                echo '<div class="swiper-slide" data-item-index="'.$i.'">';
                                echo '  <div class="tr-trip-item tr-trip-card-pro mb-30" data-item-index="'.$i.'">';
                                echo '    <div class="tr-trip-thumb fix">';
                                echo '      <img src="'.htmlspecialchars($img, ENT_QUOTES, 'UTF-8').'" alt="">';
                                echo '      <div class="tr-trip-badge">'.htmlspecialchars($label, ENT_QUOTES, 'UTF-8').'</div>';
                                echo '    </div>';
                                echo '    <div class="tr-trip-content">';
                                echo '      <h5 class="tr-trip-title"><a class="border-line-black" href="trip-details.html">'.htmlspecialchars($title, ENT_QUOTES, 'UTF-8').'</a></h5>';
                                if ($vehicle && isset($vehicle['capacity'])) {
                                    echo '      <div class="tr-trip-specs">';
                                    echo '        <span class="tr-spec-item"><i class="fa-regular fa-users"></i> '.htmlspecialchars($vehicle['capacity'], ENT_QUOTES, 'UTF-8').'</span>';
                                    if (isset($vehicle['features']) && is_array($vehicle['features']) && count($vehicle['features']) > 0) {
                                        echo '        <span class="tr-spec-item"><i class="fa-regular fa-snowflake"></i> '.htmlspecialchars($vehicle['features'][0], ENT_QUOTES, 'UTF-8').'</span>';
                                    }
                                    echo '      </div>';
                                }
                                echo '      <div class="tr-trip-actions">';
                                echo '        <a href="tel:7678336097" class="tr-action-btn tr-btn-call" aria-label="Call Now">';
                                echo '          <i class="fa-regular fa-phone"></i>';
                                echo '          <span>Call</span>';
                                echo '        </a>';
                                echo '        <a href="https://wa.me/7678336097" target="_blank" class="tr-action-btn tr-btn-whatsapp" aria-label="WhatsApp">';
                                echo '          <i class="fa-brands fa-whatsapp"></i>';
                                echo '          <span>Whats</span>';
                                echo '        </a>';
                                echo '        <a href="contact.php" class="tr-action-btn tr-btn-book" aria-label="Book Now">';
                                echo '          <i class="fa-regular fa-calendar-check"></i>';
                                echo '          <span>Book Now</span>';
                                echo '        </a>';
                                echo '      </div>';
                                echo '    </div>';
                                echo '  </div>';
                                echo '</div>';
                                $normImages = [];
                                if (isset($card['images']) && is_array($card['images'])) {
                                    foreach ($card['images'] as $im) { if (isset($im['image']) && $im['image']) { $normImages[] = $im['image']; } }
                                }
                                $normalized[] = [
                                    'title' => $title,
                                    'description' => $desc,
                                    'type' => $type,
                                    'vehicle' => $vehicle,
                                    'coverage_areas' => $coverage,
                                    'images' => $normImages,
                                ];
                                $i++;
                            }
                            ?>
                        </div>
                        <script id="tempo-items-data" type="application/json"><?php echo json_encode($normalized, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?></script>
                        <div id="trTempoModal" class="tr-modal" role="dialog" aria-modal="true" aria-labelledby="trTempoModalTitle" aria-hidden="true">
                            <div class="tr-modal-overlay" data-modal-close="true"></div>
                            <div class="tr-modal-content" role="document">
                                <button class="tr-modal-close" type="button" aria-label="Close" data-modal-close="true">×</button>
                                <div class="tr-modal-body">
                                    <div class="tr-modal-figure">
                                        <div class="tr-modal-aspect"><img id="trTempoModalImage" src="" alt=""></div>
                                        <div id="trTempoTags" class="tr-modal-tags"></div>
                                    </div>
                                    <div class="tr-modal-details">
                                        <h3 id="trTempoModalTitle" class="tr-modal-title"></h3>
                                        <div id="trTempoModalSub" class="tr-modal-sub"></div>
                                        <div class="tr-modal-specs" id="trTempoSpecs"></div>
                                        <div class="tr-modal-rating" aria-label="Rating">
                                            <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-regular fa-star"></i>
                                            <span id="trTempoRatingText" class="tr-rating-text">4.0</span>
                                        </div>
                                        <p id="trTempoModalDesc" class="tr-modal-desc"></p>
                                        <div id="trTempoCoverage" class="tr-modal-coverage"></div>
                                        <div class="tr-modal-cta">
                                            <a class="tr-btn-call" href="tel:+919878192257" aria-label="Call Pam Trips">Call Now</a>
                                            <button class="tr-btn-cancel" type="button" data-modal-close="true" aria-label="Cancel">Cancel</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <style>
                            .tr-modal{position:fixed;inset:0;display:none;align-items:center;justify-content:center;z-index:9999}
                            .tr-modal.open{display:flex;animation:trFadeIn .2s ease}
                            .tr-modal-overlay{position:absolute;inset:0;background:rgba(0,0,0,.5)}
                            .tr-modal-content{position:relative;background:#fff;max-width:980px;width:92%;border-radius:14px;box-shadow:0 10px 30px rgba(0,0,0,.2);overflow:hidden}
                            .tr-modal-body{display:flex;gap:24px;padding:24px}
                            .tr-modal-figure{flex:1;position:relative}
                            .tr-modal-aspect{position:relative;width:100%;padding-top:56.25%}
                            .tr-modal-aspect img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;border-radius:10px}
                            .tr-modal-tags{position:absolute;left:8px;top:8px;display:flex;gap:8px;flex-wrap:wrap}
                            .tr-badge{background:#4CAF50;color:#fff;padding:4px 10px;border-radius:999px;font-size:12px}
                            .tr-modal-details{flex:1}
                            .tr-modal-title{font-size:24px;line-height:1.3;margin:0 0 8px;color:#111}
                            .tr-modal-sub{font-size:16px;color:#555;margin-bottom:12px}
                            .tr-modal-specs{display:flex;align-items:center;gap:14px;flex-wrap:wrap;margin-bottom:12px}
                            .tr-modal-specs .tr-spec{display:flex;align-items:center;gap:6px;font-size:14px;color:#333;background:#f4f4f4;padding:6px 10px;border-radius:8px}
                            .tr-modal-rating{display:flex;align-items:center;gap:6px;margin-bottom:12px;color:#f5a623}
                            .tr-rating-text{font-size:14px;color:#333}
                            .tr-modal-desc{font-size:15px;color:#333;margin-bottom:12px}
                            .tr-modal-coverage .tr-price-list{margin-top:6px}
                            .tr-modal-cta{display:flex;gap:16px;margin-top:16px}
                            .tr-btn-call{display:inline-flex;align-items:center;justify-content:center;height:44px;padding:0 18px;background:#4CAF50;color:#fff;border-radius:8px;text-decoration:none}
                            .tr-btn-cancel{display:inline-flex;align-items:center;justify-content:center;height:44px;padding:0 18px;background:#757575;color:#fff;border:none;border-radius:8px}
                            .tr-modal-close{position:absolute;top:10px;right:12px;background:transparent;border:0;font-size:24px;line-height:1;cursor:pointer}
                            @media (max-width:768px){.tr-modal-body{flex-direction:column}}
                            @keyframes trFadeIn{from{opacity:0}to{opacity:1}}
                        </style>
                        <script>
                        (function(){
                            var dataEl=document.getElementById('tempo-items-data');
                            var items=[];try{items=JSON.parse(dataEl.textContent||'[]')}catch(e){items=[]}
                            var modal=document.getElementById('trTempoModal');
                            var titleEl=document.getElementById('trTempoModalTitle');
                            var subEl=document.getElementById('trTempoModalSub');
                            var descEl=document.getElementById('trTempoModalDesc');
                            var imgEl=document.getElementById('trTempoModalImage');
                            var specsEl=document.getElementById('trTempoSpecs');
                            var tagsEl=document.getElementById('trTempoTags');
                            var covEl=document.getElementById('trTempoCoverage');
                            function openModal(item){
                                if(!item){titleEl.textContent='Unable to load details';descEl.textContent='Please try again.';imgEl.removeAttribute('src');show();return}
                                titleEl.textContent=item.title||'';
                                subEl.textContent=(item.vehicle&&item.vehicle.model)?item.vehicle.model:'';
                                descEl.textContent=item.description||'';
                                var img=(item.images&&item.images.length>0)?item.images[0]:'';if(img){imgEl.setAttribute('src',img)}else{imgEl.removeAttribute('src')}
                                var specs='';
                                if(item.vehicle){
                                    var v=item.vehicle;var feats=Array.isArray(v.features)?v.features:[];
                                    specs+='<div class="tr-spec"><i class="fa-regular fa-users"></i><span>'+(v.capacity||'')+'</span></div>';
                                    var max=Math.min(4,feats.length);
                                    for(var i=0;i<max;i++){specs+='<div class="tr-spec"><i class="fa-regular fa-circle-check"></i><span>'+feats[i]+'</span></div>'}
                                }
                                specsEl.innerHTML=specs;
                                var tagText='';
                                var t=(item.title||'').toLowerCase();
                                if(item.type==='tempo'||t.indexOf('tempo traveller')!==-1){tagText='Tempo Traveller'}
                                else if(t.indexOf('suv')!==-1){tagText='SUV'}
                                else if(t.indexOf('sedan')!==-1){tagText='Sedan'}
                                else if(t.indexOf('hatchback')!==-1){tagText='Hatchback'}
                                else{tagText='Taxi'}
                                tagsEl.innerHTML=tagText?('<span class="tr-badge">'+tagText+'</span>'):'';
                                var cov='';
                                if(item.coverage_areas&&item.coverage_areas.length){
                                    cov='<div class="tr-price-list"><ul>'+item.coverage_areas.map(function(a){return '<li><span>'+a+'</span></li>'}).join('')+'</ul></div>';
                                }
                                covEl.innerHTML=cov;
                                show();
                            }
                            function show(){modal.classList.add('open');modal.setAttribute('aria-hidden','false');var btn=modal.querySelector('.tr-modal-close');if(btn)btn.focus()}
                            function hide(){modal.classList.remove('open');modal.setAttribute('aria-hidden','true')}
                            modal.addEventListener('click',function(e){if(e.target&&e.target.getAttribute('data-modal-close')==='true'){hide()}});
                            document.addEventListener('keydown',function(e){if(e.key==='Escape'){hide()}});
                            var root=modal.closest('.tr-trip-area')||document;
                            var cards=root.querySelectorAll('.tr-trip-item');
                            cards.forEach(function(card){
                                function handler(e){e.preventDefault();var idx=card.getAttribute('data-item-index');idx=parseInt(idx,10);if(isNaN(idx))return;openModal(items[idx])}
                                card.addEventListener('click',handler);
                                var link=card.querySelector('.tr-trip-title a');
                                if(link){link.addEventListener('click',handler)}
                            });
                        })();
                        </script>
                        <div class="tr-trip-arrow-wrap text-center mt-10">
                            <div class="tr-trip-arrow">
                                <button class="slider-prev">
                                    <span>
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M9.57031 5.92969L3.50031 11.9997L9.57031 18.0697" stroke="currentcolor" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                                            <path d="M20.5 12H3.67" stroke="currentcolor" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                    </span>
                                </button>
                                <button class="slider-next">
                                    <span>
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M14.4297 5.92969L20.4997 11.9997L14.4297 18.0697" stroke="currentcolor" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                                            <path d="M3.5 12H20.33" stroke="currentcolor" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                    </span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
<!-- trip-area-end -->

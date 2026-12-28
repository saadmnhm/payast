@extends('front.layout')

@section('content')

    @php
        $mobileBrands = $mobileBrands ?? collect();
        $mobileConstructeurs = $mobileConstructeurs ?? collect();
    @endphp
    @if($mobileBrands->count() || $mobileConstructeurs->count())
        <section class="mobile-stories-nav" aria-label="Marques et constructeurs">
            <div class="container">
                            <div class="mobile-stories-head">
                <h2>TROUVER PAR MARQUE</h2>
                <div class="mobile-stories-tabs">
                    @if($mobileConstructeurs->count())
                        <button type="button" class="stories-tab active" data-stories-tab="constructeurs">Constructeurs</button>
                    @endif
                    @if($mobileBrands->count())
                        <button type="button" class="stories-tab {{ $mobileConstructeurs->count() ? '' : 'active' }}" data-stories-tab="marques">Marques</button>
                    @endif
                </div>
            </div>

            @if($mobileConstructeurs->count())
                <div class="stories-rail active" data-stories-rail="constructeurs">
                    @foreach($mobileConstructeurs as $constructeur)
                        <a href="{{ route('front.list', ['constructeur' => [$constructeur->id]]) }}" class="story-item">
                            <span class="story-ring">
                                <span class="story-avatar">
                                    @if($constructeur->image)
                                        <img src="{{ asset('uploads/'.$constructeur->image) }}" alt="{{ $constructeur->label }}" loading="lazy">
                                    @else
                                        <span class="story-initial">{{ strtoupper(mb_substr($constructeur->label, 0, 2)) }}</span>
                                    @endif
                                </span>
                            </span>
                            <span class="story-name">{{ $constructeur->label }}</span>
                        </a>
                    @endforeach
                </div>
            @endif

            @if($mobileBrands->count())
                <div class="stories-rail {{ $mobileConstructeurs->count() ? '' : 'active' }}" data-stories-rail="marques">
                    @foreach($mobileBrands as $brand)
                        <a href="{{ route('front.list', ['brand' => [$brand->id]]) }}" class="story-item">
                            <span class="story-ring">
                                <span class="story-avatar">
                                    @if($brand->image)
                                        <img src="{{ asset('uploads/'.$brand->image) }}" alt="{{ $brand->label }}" loading="lazy">
                                    @else
                                        <span class="story-initial">{{ strtoupper(mb_substr($brand->label, 0, 2)) }}</span>
                                    @endif
                                </span>
                            </span>
                            <span class="story-name">{{ $brand->label }}</span>
                        </a>
                    @endforeach
                </div>
            @endif
            </div>
        </section>
    @endif

        <div class="title-page">
            <h1>Le meilleur choix de pièces auto en ligne au Maroc</h1>
        </div>
    <!-- Hero Section -->
    <section class="hero" id="home">
        <div class="container">
            
            <p>RECHERCHEZ PAR MARQUE</p>
            <form class="search-form" action="{{ route('front.list') }}" method="GET">
                <select name="brand[]" id="brandSelect" class="form-select-modern">
                    <option value="">SÉLECTIONNER UNE MARQUE</option>
                    @php
                        $searchBrands = \App\Models\Brand::where('is_active', true)
                            ->whereHas('pieces')
                            ->orderBy('label')
                            ->get();
                    @endphp
                    @foreach($searchBrands as $brand)
                        <option value="{{ $brand->id }}">{{ $brand->label }}</option>
                    @endforeach
                </select>
                <button type="submit">
                    <i class="fas fa-search"></i> RECHERCHER
                </button>
            </form>
            
        </div>
    </section>



    <section class="slides">

        <div class="container p-0 mt-4 slides-container">
            <div class="controls">
                <button id="prevButton"><i class="ri-arrow-left-s-line"></i></button>
                <button id="nextButton"><i class="ri-arrow-right-s-line"></i></button>
            </div>
            <div class="slides-inner">
                <div class="slide">
                    <img src="{{asset('assets/site/image/test-slider.png')}}" alt="">
                </div>
                <div class="slide">2</div>
                <div class="slide">3</div>
                <div class="slide">4</div>
                <div class="slide">5</div>
            </div>
      </div>
    </section>



        <!-- Brands -->
<section class="brands" id="brands">
    <div class="container">
        <h2>TROUVER LA PIÈCE PAR CONSTRUCTEUR</h2>
        <div class="brand-logos">
            <div class="owl-carousel">
                @php
                    $frontendconstructeurs = \App\Models\Constructeur::where('is_active', true)->orderBy('label')->get();
                @endphp
                @foreach($frontendconstructeurs as $constructeur)
                    <div class="item">
                        <div class="constructeur-logo" >
                            @if($constructeur->image)
                                <img src="{{ asset('uploads/'.$constructeur->image) }}" alt="{{ $constructeur->label }}">
                            @else
                                {{ $constructeur->label }}
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>




    



    <!-- Services -->
    <section class="services" id="services">
        <div class="container">
            <h2>PIASSAT À VOTRE SERVICE</h2>
                <!-- Gallery -->
            <div class="container">
                <div class="gallery animate-in">
                    <div class="gallery-item">
                        <img src="{{ asset('assets/site/image/depot.jpg') }}" alt="Shop">
                        <div class="gallery-overlay">
                            <h3>Visitez nos magasins</h3>
                            <p>Découvrez notre gamme complète</p>
                        </div>
                    </div>
                    <div class="gallery-item">
                        <img src="{{ asset('assets/site/image/diag.png') }}" alt="Shops">
                        <div class="gallery-overlay">
                            <h3>Nos révision</h3>
                            <p>Demandez une révision de votre véhicule</p>
                        </div>
                    </div>
                    <div class="gallery-item">
                        <img src="{{ asset('assets/site/image/slide3.png') }}" alt="Service">
                        <div class="gallery-overlay">
                            <h3>Services professionnels</h3>
                            <p>Installation et conseils d'experts</p>
                        </div>
                    </div>
                </div>
            </div>
            <!-- <div class="service-cards">
                <div class="service-card">
                    <div class="service-icon"><i class="fas fa-shopping-bag"></i></div>
                    <h3>Achetez des pièces neuves en ligne</h3>
                    <p>Profitez d'un large choix de pièces automobiles de qualité avec livraison rapide partout au Maroc</p>
                </div>
                <div class="service-card">
                    <div class="service-icon"><i class="fas fa-tools"></i></div>
                    <h3>Installez vos pièces au garage</h3>
                    <p>Service professionnel d'installation par nos mécaniciens experts dans nos ateliers partenaires</p>
                </div>
                <div class="service-card">
                    <div class="service-icon"><i class="fas fa-user-tie"></i></div>
                    <h3>Accédez au compte Pro</h3>
                    <p>Tarifs spéciaux pour professionnels, garagistes et revendeurs avec avantages exclusifs</p>
                </div>
            </div> -->
        </div>
    </section>

    <!-- Categories -->
    <section class="categories" id="categories">
        <div class="container">
            <div class="title-group">
                <h2>TOP CATÉGORIES</h2>
                <p style="margin-bottom: 40px; color: #666;">Toutes les pièces dont vous avez besoin</p>
            </div>

            <div class="category-grid">
                <div class="category-item" >
                    <div class="category-icon"><img src="{{ asset('assets/site/image/batterie.png')}}" alt=""></div>
                    <h3>BATTERIE</h3>
                </div>
                <div class="category-item" >
                    <div class="category-icon"><img src="{{ asset('assets/site/image/filteraair.jpg')}}" alt=""></div>
                    <h3>FILTRE À AIR</h3>
                </div>
                <div class="category-item" >
                    <div class="category-icon"><img src="{{ asset('assets/site/image/plaquettesfreins.png')}}" alt=""></div>
                    <h3>PLAQUETTES DE FREIN</h3>
                </div>
                <div class="category-item" >
                    <div class="category-icon"><img src="{{ asset('assets/site/image/filtercarburant.png')}}" alt=""></div>
                    <h3>FILTRE À CARBURANT</h3>
                </div>
                <div class="category-item" >
                    <div class="category-icon"><img src="{{ asset('assets/site/image/parbrise.jpg')}}" alt=""></div>
                    <h3>PARE-BRISE</h3>
                </div>
                <div class="category-item" >
                    <div class="category-icon"><img src="{{ asset('assets/site/image/nettoyage-lavage.png')}}" alt=""></div>
                    <h3>NETTOYAGE / LIQUIDE</h3>
                </div>
                <div class="category-item" >
                    <div class="category-icon"><img src="{{ asset('assets/site/image/huile.jpg')}}" alt=""></div>
                    <h3>HUILE / VIDANGE</h3>
                </div>
                <div class="category-item" >
                    <div class="category-icon"><img src="{{ asset('assets/site/image/kit-distribution.jpg')}}" alt=""></div>
                    <h3>KIT DE DISTRIBUTION</h3>
                </div>
            </div>
        </div>
    </section>



        <section class="brands" id="brands">
        <div class="container">
            <h2>NOS MARQUES PARTENAIRES</h2>
            <div class="brand-logos">
                <div class="owl-carousel2 owl-carousel">
                        @php
                            $frontendBrands = \App\Models\Brand::where('is_active', true)->orderBy('label')->get();
                        @endphp
                        @foreach($frontendBrands as $brand)
                            <div class="item">
                                <div class="brand-logo" >
                                    @if($brand->image)
                                        <img src="{{ asset('uploads/'.$brand->image) }}" alt="{{ $brand->label }}">
                                    @else
                                        {{ $brand->label }}
                                    @endif
                                </div>
                            </div>
                        @endforeach
                </div>
            </div>
        </div>
    </section>

    <!-- Products -->
    <section class="products" id="products">
        <div class="container">
            <h2>LES MEILLEURES VENTES</h2>
            <p style="text-align: center; margin-bottom: 40px; color: #666;">Découvrez nos produits les plus populaires</p>
            <div class="product-grid" id="productGrid">
                @php
                    $promotionPieces = \App\Models\Piece::where('is_active', true)
                        ->whereHas('activePromotion')
                        ->with(['brand', 'activePromotion'])
                        ->inRandomOrder()
                        ->limit(3)
                        ->get();
                @endphp
                
                @foreach($promotionPieces as $piece)
                    <div class="product-card">
                        <a href="{{ route('front.piece.show', $piece->id) }}" class="text-decoration-none" style="color:#e31e24">

                            <span class="product-badge">EN PROMOTION</span>
                            <img class="product-image" src="uploads/{{ $piece->image }}" alt="{{ $piece->name }}">
                            <h3>{{ $piece->name }}</h3>
                            @if($piece->activePromotion)
                                <p class="price">
                                    <span style="text-decoration: line-through; color: #999; font-size: 14px;">{{ number_format($piece->price, 2) }} DH</span>
                                    <span style="color: #e31e24; font-weight: bold;">{{ number_format($piece->activePromotion->price_promo, 2) }} DH</span>
                                </p>
                            @else
                                <p class="price">{{ number_format($piece->price, 2) }} DH</p>
                            @endif
                            <button class="add-to-cart" onclick="addToCart('{{ addslashes($piece->name) }}', '{{ $piece->image_url }}', {{ $piece->activePromotion ? $piece->activePromotion->price_promo : $piece->price }}, '{{ $piece->reference }}')">
                                <i class="fas fa-cart-plus"></i> Ajouter
                            </button>
                        </a>
                    </div>
                @endforeach
                
                <div class="product-card promo-card">
                    <h3>CONSULTEZ NOS PRODUITS EN PROMOTION</h3>
                    <div class="promo-discount">-60%</div>
                    <p>Sur une sélection de produits</p>
                    <a href="{{ route('front.promotion.promo') }}" class="promo-btn">VOIR LES PROMOS</a>
                </div>
            </div>
        </div>
    </section>

    

    <!-- Newsletter -->
    <section class="newsletter">
        <div class="container">
            <h2>Restez Informé de Nos Offres</h2>
            <p>Inscrivez-vous à notre newsletter et recevez nos meilleures promotions</p>
            <form class="newsletter-form" onsubmit="subscribeNewsletter(event)">
                <input type="email" placeholder="Votre adresse email" required>
                <button type="submit">
                    <i class="fas fa-paper-plane"></i> S'inscrire
                </button>
            </form>
        </div>
    </section>

@endsection

@section('scripts')
<script>
    // Slider Functionality
var slideDelay = 1.5;
var slideDuration = 0.3;

var slides = document.querySelectorAll(".slide");
var prevButton = document.querySelector("#prevButton");
var nextButton = document.querySelector("#nextButton");

for (var i = 0; i < slides.length; i++) {
  TweenLite.set(slides[i], {
    backgroundColor: Math.random() * 0xffffff,
    xPercent: i * 100
  });
}

var wrap = wrapPartial(-100, (slides.length - 1) * 100);
var timer = TweenLite.delayedCall(slideDelay, autoPlay);
var animation = null;

prevButton.addEventListener("click", function() {
  animateSlides(100);
});

nextButton.addEventListener("click", function() {
  animateSlides(-100);
});

function animateSlides(delta) {
    
  animation = TweenMax.to(slides, slideDuration, {
    xPercent: function(i, target) {      
      return (Math.round(target._gsTransform.xPercent / 100) * 100) + delta;
    },
    modifiers: {
      xPercent: wrap
    },
    onComplete: restartTimer
  });  
}

function autoPlay() {  
  if (!animation) {
    animateSlides(-100);
  }
}

function restartTimer() {  
  if (animation === this) {
    animation = null;
    timer.restart(true);
  }
}

function wrapPartial(min, max) {  
  var r = max - min;  
  return function(value) {
    var v = value - min;
    return ((r + v % r) % r) + min;
  }
}

// Mobile stories tabs
document.querySelectorAll('.stories-tab').forEach(function(tab) {
  tab.addEventListener('click', function() {
    var target = tab.getAttribute('data-stories-tab');
    document.querySelectorAll('.stories-tab').forEach(function(t) {
      t.classList.toggle('active', t === tab);
    });
    document.querySelectorAll('.stories-rail').forEach(function(rail) {
      rail.classList.toggle('active', rail.getAttribute('data-stories-rail') === target);
    });
  });
});

</script>
@endsection


    
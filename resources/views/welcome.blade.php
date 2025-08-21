<x-layout>
    <div class="container-fluid text-center">
        <div class="row ">
            <div class="col-12">
                <h1 class="display-1 titleHero"><strong>PRESTO.IT</strong></h1>
            </div>
        </div>
    </div>
    <section class="section_1 container-fluid">
        <div class="row">
            <div class="col-12 col-md-6 d-flex align-items-center">
                <h3 class=" text-center shadow p-3 text-accentC rounded">
                    Ridare vita agli oggetti e semplificare la
                    compravendita tra persone.
                    <br>

                    Presto è semplice, veloce, sicuro.
                    <span class="text-secondaryC">Pubblica. Compra. Collabora.</span>
                    <br>

                    Fallo Presto!</h3>
            </div>
            <div class="col-12 col-md-6 d-flex justify-content-center align-items-center">
                <img class="img-fluid img_home" src="/media/chatgp.png" alt="img-home">
            </div>
        </div>
    </section>
    <section>
           <div class="container-fluid text-center card_div">
                <div class="row">
                   @if (session()->has('errorMessage'))
                       <div class="alert alert-danger">
                         {{ session('errorMessage') }}
                       </div>
                   @endif
                   @if (session()->has('message'))
                     <div class="alert alert-success">
                        {{ session('message') }}
                     </div>
                   @endif
              </div>
                <div class="row justify-content-center">
                   <div class="col-12 mb-5">
                     <h2 class="text-secondaryC">Ultimi annunci pubblicati, non perdere l'occasione!</h2>
                   </div>
                         <!-- Swiper -->
                        <div class="swiper mySwiper">
                           <div class="swiper-wrapper">
                             @forelse ($articles as $article)
                               <div class="swiper-slide d-flex justify-content-center">
                                    <x-card :article="$article" />
                               </div>
                              @empty
                                  <div class="col-12">
                                     <h3>Non sono ancora presenti articoli</h3>
                                  </div>
                            </div>
                               @endforelse
                        </div>
                          <div class="swiper-pagination"></div>
                </div>
                   <div class="row mt-5 align-items-center">
                      <div class="col-12 col-md-6 d-flex justify-content-center">
                        <img class="img-fluid " src="/media/connections-2099068_640.png" alt="illustrazione connessioni">
                      </div>
                        <div class="col-12 col-md-6">
                           <h3 class=" text-center shadow p-3 text-accentC rounded"><span class="text-secondaryC">Presto</span> mette al primo posto le connessioni, per rendere possibili scambi in tutto il mondo.</h3>
                       </div>
                   </div>
            </div>
    </section>
      <!-- Swiper JS -->
  <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

  <!-- Initialize Swiper -->
    <script>
        var swiper = new Swiper(".mySwiper", {
            spaceBetween: 15,
            freeMode: true,
            pagination: {
                el: ".swiper-pagination",
                clickable: true,
            },
            breakpoints: {
          640: {
            slidesPerView: 1,
          },
          768: {
            slidesPerView: 2,
          },
          1024: {
            slidesPerView: 4,
          },
        },
        });
    </script>
</x-layout>

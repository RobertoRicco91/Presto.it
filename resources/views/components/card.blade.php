<div class=" articleCard card " style="width: 18rem;">
  <img src="{{$article->images->isNotEmpty() ? $article->images->first()->getUrl(500, 500) : '/media/img1.png'}}" class="card-img-top img-fluid imgCard" alt="immagine dell'articolo: {{$article->title}}">
  <div class="card-body bg-whiteC text-center">
    <h4 class="card-title">{{$article->title}}</h4>
    <p class="card-text">€ {{$article->prize}}</p>
    <a class="cardAnchor" href="{{route('byCategory', ['category'=>$article->category])}}">{{$article->category->name}}</a>
    <hr>
    <div class="text-center">
      <a class="cardAnchor btnDetail" href="{{route('article.show', compact('article'))}}">Dettaglio</a>
    </div>
  </div>
</div>

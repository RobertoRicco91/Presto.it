<form action="{{route('setLocale', $lang)}}" class="d-inline" method="POST">
    @csrf
    <div class="d-flex justify-content-center">
       <button class="btn" type="submit">
         <img width="15" height="15" src="{{asset('vendor/blade-flags/language-' .$lang .'.svg')}}">
       </button>
    </div>
</form>
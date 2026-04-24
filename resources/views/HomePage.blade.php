@extends('layouts.comixLayouts')
@section('title')
Home
@endsection
@php
$cards=config('comics')
@endphp
@section('contenuto')
<div class='bg-dark py-5'>
    <div class='container d-flex flex-wrap col-8 gap-2'>
        @foreach ($cards as $card)
         <x-card>
            <x-slot:img>{{$card['thumb']}}</x-slot>
            {{$card['series']}}
         </x-card>
        @endforeach
        <div class="d-flex justify-content-center w-100"> <button class='btn btn-primary text-center'>learn more</button></div>
       
    </div>
</div>
<div class='bg-primary text-white d-flex justify-content-around'>
  <div class=' dc-container d-flex align-items-center '>
    <img class='m-3 h-50' src="{{Vite::asset('resources/img/buy-comics-digital-comics.png')}}" alt="">
    <p class='aling-center'>DIGITAL COMIX</p>
  </div>
  <div class=' dc-container d-flex align-items-center '>
    <img class='m-3 h-50' src="{{Vite::asset('resources/img/buy-comics-digital-comics.png')}}" alt="">
    <p class='aling-center'>DIGITAL COMIX</p>
  </div>
  <div class=' dc-container d-flex align-items-center '>
    <img class='m-3 h-50' src="{{Vite::asset('resources/img/buy-comics-digital-comics.png')}}" alt="">
    <p class='aling-center'>DIGITAL COMIX</p>
  </div>
  <div class=' dc-container d-flex align-items-center '>
    <img class='m-3 h-50' src="{{Vite::asset('resources/img/buy-comics-digital-comics.png')}}" alt="">
    <p class='aling-center'>DIGITAL COMIX</p>
  </div>
  <div class=' dc-container d-flex align-items-center '>
    <img class='m-3 h-50' src="{{Vite::asset('resources/img/buy-comics-digital-comics.png')}}" alt="">
    <p class='aling-center'>DIGITAL COMIX</p>
  </div>
</div>

@endsection
@extends('layouts.app')

@section('content')
<div class="grid grid-cols-12 gap-4 md:gap-6">
  <div class="col-span-12 pt-10 text-6xl font-black" >

    <center>
      <h1>SELAMAT DATANG</h1>
      <h2>DI APLIKASI <br>INVENTORY BARANG</h2>
      <div class="mt-4 text-lg font-medium text-gray-600 dark:text-gray-400">
        <p>Silahkan masukkan barang melalui menu Data Barang atau silahkan klik link ini <a href="{{ route('barang.index') }}" class="text-blue-500 hover:text-blue-700">Data Barang</a></p>
      </div>
      

    </center>
  </div>

</div>
@endsection
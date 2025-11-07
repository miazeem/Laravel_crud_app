<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>

<body>
    <h1>Edit a Prodect</h1>
    <div>
        @if ($errors->any())

        <ul>
            @foreach ( $errors->all() as $error)

            <li>{{ $error }}</li>
                
            @endforeach
        </ul>

            
        @endif
    </div>
    <form method="post" action="{{ route('product.update',['product' => $product]) }}">
        @csrf
        @method('put');
        <div>
            <label for="">Name</label>
            <input type="text" name="name" placeholder="name" value="{{ $product->name }}">
        </div>
          <br>
        <div>
            <label for="">Qty</label>
            <input type="text" name="qty" placeholder="qty" value="{{ $product->qty }}">
        </div>
        <br>
        <div>
            <label for="">Price</label>
            <input type="text" name="price" placeholder="name" value="{{ $product->price }}">
        </div>
          <br>
        <div>
            <label for="">Description</label>
            <textarea name="description" placeholder="description"></textarea>
        </div>
         <br>
        <div>
            <input type="submit" value="Update">
        </div>

    </form>

</body>

</html>
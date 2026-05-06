@if($errors->any())
<div style="color:red;">
    <ul>
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif
<form action="/store" method="POST" enctype="multipart/form-data">
@csrf
<input type="text" name="name" required placeholder="Enter Name" value="{{ old('name') }}"><br>

<input type="email" name="email" required placeholder="Enter Email" value="{{ old('email') }}"><br>

<input type="text" name="cnic" required placeholder="12345-1234567-1" value="{{ old('cnic') }}"><br>

<input type="text" name="telephone" required placeholder="03001234567" value="{{ old('telephone') }}"><br>

<textarea name="comments" placeholder="Enter Comments">{{ old('comments') }}</textarea><br>

<input type="file" name="photo"><br>
<button>Submit</button>
</form>
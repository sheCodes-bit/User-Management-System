<form action="/update/{{ $user->id }}" method="POST" enctype="multipart/form-data">
@csrf
<input type="text" name="name" value="{{ $user->name }}"><br>
<input type="email" name="email" value="{{ $user->email }}"><br>
<input type="text" name="cnic" value="{{ $user->cnic }}"><br>
<input type="text" name="telephone" value="{{ $user->telephone }}"><br>
<textarea name="comments">{{ $user->comments }}</textarea><br>
<input type="file" name="photo"><br>
<button>Update</button>
</form>
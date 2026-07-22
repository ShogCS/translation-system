<form action="/requests/3/translate" method="POST" enctype="multipart/form-data">
    @csrf
    <input type="file" name="translated_file">
    <button type="submit">Translate & Resolve Request #1</button>
</form>
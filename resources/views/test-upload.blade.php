<form action="/submit-request" method="POST" enctype="multipart/form-data">
    @csrf
    <input type="file" name="file"><br><br>
    Source Language ID: <input type="number" name="source_lang_id" value="1"><br><br>
    Target Language ID: <input type="number" name="target_lang_id" value="2"><br><br>
    <button type="submit">Submit</button>
</form>
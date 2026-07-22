<form action="/requests/3/approve" method="POST">
    @csrf
    <button type="submit">Approve Request #3</button>
</form>
<br>
<form action="/requests/3/reject" method="POST">
    @csrf
    <input type="text" name="reason" placeholder="Rejection reason">
    <button type="submit">Reject Request #1</button>
</form>
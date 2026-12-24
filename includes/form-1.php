<form  action="form-1.php" method="post">
<div class="div-grid">
	<label class="label-col" for="u_name">User Name</label>
	<input class="input-col"  type="text" name="user_name" id="u_name" required
>
	<label class="label-col" for="u_email">Email</label>
	<input class="input-col" type="email" name="user_email" id="u_email" required>

	<label class="label-col" for="u_nick">Address</label>
	<input class="input-col" type="text" name="user_address" id="u_nick">

	<label class="label-col">Additional info about you (bio, hobby, preferences)</label>
	<textarea class="input-col"></textarea>
</div>

<div class="el-center">
<select id="user_type" name="user_type">
<option value="default">Выберите тип</option>
<option value="single">Физическое лицо</option>
<option value="commersial">Юридическое лицо</option>

</select>
</div>

<div class="el-center">
<p>Rating:

	1 <input type="radio" name="rating" value="1">&nbsp;
	2 <input type="radio" name="rating" value="2">&nbsp;
	3 <input type="radio" name="rating" value="3">
</p>

	<p><input type="checkbox" name="term" value="false"> I read &amp; agree with term and conditions</p>

</div>

<div class="el-center">
<button class="btn-send" type="submit">Отравить данные</button>
</div>


</form>

<pre> <? var_dump($_POST); ?> </pre>

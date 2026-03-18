<form action="/tipp/<?=$_GET['action']?>" method="post">
	<input type="hidden" name="postKocsma" value="<?=$sitebase->kocsma['ID']?>" />
	
	<select name='tipp-hazai'>
		<option value='0'>0</option>
		<option value='1'>1</option>
		<option value='2'>2</option>
		<option value='3'>3</option>
		<option value='4'>4</option>
		<option value='5'>5</option>
		<option value='6'>6</option>
		<option value='7'>7</option>
		<option value='8'>8</option>
		<option value='9'>9</option>
	</select>
	
	-
	
	<select name='tipp-vendeg'>
		<option value='0'>0</option>
		<option value='1'>1</option>
		<option value='2'>2</option>
		<option value='3'>3</option>
		<option value='4'>4</option>
		<option value='5'>5</option>
		<option value='6'>6</option>
		<option value='7'>7</option>
		<option value='8'>8</option>
		<option value='9'>9</option>
	</select><br /><br />
	
	<input type='submit' value='Tipp megtétele!' />
</form>
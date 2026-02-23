<div>
<h2>Add Employee detail</h2> 
   <form action="addUser" method="post">
    @csrf
    <div>
        <h4>User Skill</h4>
        <input type="checkbox" name="skill[]" value="PHP" id="php">
        <label for="php" >PHP</label>
        
        <input type="checkbox" name="skill[]" value="Node" id="Node">
        <label for="Node" >Node</label>
        
        <input type="checkbox" name="skill[]" value="Javascript" id="Javascript">
        <label for="Javascript" >Javascript</label>
        
        <input type="checkbox" name="Java" value="" id="Java">
        <label for="Java" >Java</label>
<div>
    <h4>Gender</h4>
        <input type="radio" name="gender" value="male" id="male">
        <label for="male" >male</label>
        
        <input type="radio" name="gender" value="female" id="female">
        <label for="female" >female</label>
        
</div>

<div>
    <h4>Hobby</h4>
        <select name="hobby">
            <option value = "Programming">Programming</option>
            <option value = "Cooking">Cooking</option>
            <option value = "Baking">Baking</option>
</select>
</div>
<h5>Age</h5>
<div>
    <input type="range" name="age" min="18" maxx="100">
</div>
<button>Add new emplyoee</button>
</form>
</div>


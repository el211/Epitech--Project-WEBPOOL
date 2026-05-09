<form method="post" class="skill-row">
    <input type="hidden" name="id" value="{{ID}}">
    <input type="text" name="name" value="{{NAME}}" list="skills-suggestions" required>
    <select name="level">
        <option value="Beginner" {{SEL_BEG}}>Beginner</option>
        <option value="Proficient" {{SEL_PRO}}>Proficient</option>
        <option value="Expert" {{SEL_EXP}}>Expert</option>
    </select>
    <button type="submit" name="action" value="update_skill" class="btn btn-small">Save</button>
    <button type="submit" name="action" value="delete_skill"
            class="btn btn-small btn-danger"
            onclick="return confirm('Delete this skill?');">x</button>
</form>

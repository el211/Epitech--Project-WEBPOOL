<form method="post" class="form-grid edit-row">
    <input type="hidden" name="action" value="update_experience">
    <input type="hidden" name="id" value="{{ID}}">

    <label class="full">Title / Company
        <input type="text" name="name" value="{{NAME}}" required>
    </label>
    <label>Start date
        <input type="date" name="startdate" value="{{START}}">
    </label>
    <label>End date
        <input type="date" name="enddate" value="{{END}}">
    </label>
    <label class="full">Description
        <textarea name="description" rows="3">{{DESC}}</textarea>
    </label>
    <div class="form-actions full">
        <button type="submit" class="btn btn-primary">Save</button>
        <button type="submit"
                class="btn btn-danger"
                formaction="edit.php?user_id={{UID}}"
                name="action" value="delete_experience"
                onclick="return confirm('Delete this experience?');">
            Delete
        </button>
    </div>
</form>

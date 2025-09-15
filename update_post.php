<?php
require_once("general.php");
require_once("database.php");

General::session_maintainance(2);

$post_id = $_GET['id']; 

$query = "SELECT * FROM post WHERE post_id = $post_id";
$post = mysqli_fetch_assoc($database->execute_query($query));

$blogs = $database->execute_query("SELECT * FROM blog WHERE user_id = '".$_SESSION['user']['user_id']."'");

$categories = $database->execute_query("SELECT * FROM category");

$selected_categories = [];
$cat_result = $database->execute_query("SELECT category_id FROM post_category WHERE post_id = $post_id");
while($cat = mysqli_fetch_assoc($cat_result)) {
    $selected_categories[] = $cat['category_id'];
}

$attachments = $database->execute_query("SELECT * FROM post_atachment WHERE post_id = $post_id");
$database->execute_query("DELETE FROM post_atachment WHERE post_id = '".$post_id."'");

?>

<div class="card mx-auto shadow-sm">
    <div class="card-header bg-primary text-white">
    <h4 class="mb-0 text-center">Update Post</h4>
    </div>
    <div class="card-body">
    <form action="process.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="post_id" value="<?= $post_id ?>">
        <div class="mb-3">
            <label class="form-label">Title</label>
            <input type="text" class="form-control" name="post_title" value="<?= $post['post_title']?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Blog</label>
            <select class="form-select" name="blog_id">
                <option selected disabled>Select Blog</option>
                <?php while($blog = mysqli_fetch_assoc($blogs)) { ?>
                <option value="<?= $blog['blog_id']; ?>" <?= $blog['blog_id'] == $post['blog_id'] ? 'selected' : '' ?>>
                <?= $blog['blog_title']; ?>
                </option>
            <?php } ?>
            </select>
        </div>
        <div class="mb-3">
            <label for="category" class="form-label">Category</label>
            <select multiple name="category[]" id="category_id" class="filter-multi-select">
                <?php while($cat = mysqli_fetch_assoc($categories)) { ?>
                <option value="<?= $cat['category_id']; ?>" <?= in_array($cat['category_id'], $selected_categories) ? 'selected' : '' ?>>
                <?= $cat['category_title']; ?>
                </option>
                <?php } ?>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Summary</label>
            <textarea class="form-control" rows="5" name="summary"><?= htmlspecialchars($post['post_summary'])?></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea class="form-control" rows="5" name="description"><?= htmlspecialchars($post['post_description'])?></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Upload Image</label>
            <input type="file" name="postImage" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">Post Attachment Title</label>
            <input type="text" class="form-control" name="attach_title" placeholder="Enter post title">
        </div>
        <div class="mb-3">
            <label class="form-label">Post Attachment</label>
            <input type="file" name="attachment[]" class="form-control" multiple>
        </div>
        <div class="mb-3">
            <label class="form-label" for="allowComments">Allow Comments</label>
            <select class="form-select" id="comment_allow" name="is_comment_allowed">
               <option selected disabled>Select Comment Allow</option>
               <option value="0">0</option>
               <option value="1">1</option>
            </select>
        </div>
        <div class="d-flex justify-content-center">
        <button type="submit" name="update_post" class="btn btn-primary text-center">Update Post</button>
        </div>
    </form>
    </div>
</div>
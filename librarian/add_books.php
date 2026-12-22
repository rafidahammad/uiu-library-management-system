<?php include('header.php'); ?>
<?php include('session.php'); ?>
<?php include('navbar_books.php'); ?>

<div class="container">

    <div class="margin-top">

        <div class="row">

            <div class="span12">

                <div class="alert alert-warning">

                    <button type="button" class="close" data-dismiss="alert">&times;</button>

                    <strong>
                        <i class="icon-book icon-large"></i>
                        Add New Book - UIU Central Library
                    </strong>

                </div>

                <p>

                    <a href="books.php" class="btn btn-warning">

                        <i class="icon-arrow-left"></i>

                        Back to Books

                    </a>

                </p>

                <div class="well">

                    <h3 style="color:#F58220;margin-bottom:20px;">

                        Book Information

                    </h3>

                    <form class="form-horizontal"
                          method="POST"
                          action="books_save.php"
                          enctype="multipart/form-data">

                        <div class="control-group">

                            <label class="control-label">

                                Book Title

                            </label>

                            <div class="controls">

                                <input type="text"
                                       class="span5"
                                       name="book_title"
                                       placeholder="Enter Book Title"
                                       required>

                            </div>

                        </div>

                        <div class="control-group">

                            <label class="control-label">

                                Category

                            </label>

                            <div class="controls">

                                <select name="category_id"
                                        class="span5"
                                        required>

                                    <option value="">Select Category</option>

                                    <?php
                                    $cat_query=mysqli_query($conn,"SELECT * FROM category");

                                    while($cat_row=mysqli_fetch_array($cat_query)){
                                    ?>

                                    <option value="<?php echo $cat_row['category_id']; ?>">

                                        <?php echo $cat_row['classname']; ?>

                                    </option>

                                    <?php } ?>

                                </select>

                            </div>

                        </div>

                        <div class="control-group">

                            <label class="control-label">

                                Author

                            </label>

                            <div class="controls">

                                <input type="text"
                                       class="span5"
                                       name="author"
                                       placeholder="Author Name"
                                       required>

                            </div>

                        </div>

                        <div class="control-group">

                            <label class="control-label">

                                Number of Copies

                            </label>

                            <div class="controls">

                                <input type="number"
                                       class="span2"
                                       name="book_copies"
                                       min="1"
                                       placeholder="Copies"
                                       required>

                            </div>

                        </div>

                        <div class="control-group">

                            <label class="control-label">

                                Publication

                            </label>

                            <div class="controls">

                                <input type="text"
                                       class="span5"
                                       name="book_pub"
                                       placeholder="Publication Name"
                                       required>

                            </div>

                        </div>

                        <div class="control-group">

                            <label class="control-label">

                                Publisher

                            </label>

                            <div class="controls">

                                <input type="text"
                                       class="span5"
                                       name="publisher_name"
                                       placeholder="Publisher Name"
                                       required>

                            </div>

                        </div>

                        <div class="control-group">

                            <label class="control-label">

                                ISBN

                            </label>

                            <div class="controls">

                                <input type="text"
                                       class="span5"
                                       name="isbn"
                                       placeholder="ISBN Number"
                                       required>

                            </div>

                        </div>

                        <div class="control-group">

                            <label class="control-label">

                                Copyright Year

                            </label>

                            <div class="controls">

                                <input type="text"
                                       class="span3"
                                       name="copyright_year"
                                       placeholder="2026"
                                       required>

                            </div>

                        </div>

                        <div class="control-group">

                            <label class="control-label">

                                Status

                            </label>

                            <div class="controls">

                                <select name="status"
                                        class="span5"
                                        required>

                                    <option value="">Select Status</option>

                                    <option>New</option>

                                    <option>Old</option>

                                    <option>Lost</option>

                                    <option>Damage</option>

                                    <option>Subject for Replacement</option>

                                </select>

                            </div>

                        </div>

                        <hr>

                        <div class="control-group">

                            <div class="controls">

                                <button type="submit"
                                        name="submit"
                                        class="btn btn-warning">

                                    <i class="icon-save"></i>

                                    Save Book

                                </button>

                                &nbsp;

                                <a href="books.php"
                                   class="btn btn-inverse">

                                    Cancel

                                </a>

                            </div>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

<?php include('footer.php'); ?>
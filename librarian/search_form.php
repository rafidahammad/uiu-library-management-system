<!-- Modal -->
<div id="myModal" class="modal hide fade" tabindex="-1"
     role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">

    <div class="modal-header">
        <h3 id="myModalLabel">
            <i class="icon-search"></i> Advanced Book Search
        </h3>
    </div>

    <div class="modal-body">

        <form class="form-horizontal"
              method="post"
              action="advance_search.php">

            <!-- Title -->
            <div class="control-group">
                <label class="control-label">Title</label>

                <div class="controls">
                    <input type="text"
                           name="title"
                           placeholder="Book Title">
                </div>
            </div>


            <!-- Author -->
            <div class="control-group">
                <label class="control-label">Author</label>

                <div class="controls">
                    <input type="text"
                           name="author"
                           placeholder="Author Name">
                </div>
            </div>


            <!-- ISBN -->
            <div class="control-group">
                <label class="control-label">ISBN</label>

                <div class="controls">
                    <input type="text"
                           name="isbn"
                           placeholder="ISBN Number">
                </div>
            </div>


            <!-- Publisher -->
            <div class="control-group">
                <label class="control-label">Publisher</label>

                <div class="controls">
                    <input type="text"
                           name="publisher"
                           placeholder="Publisher Name">
                </div>
            </div>


            <!-- Category -->
            <div class="control-group">
                <label class="control-label">Category</label>

                <div class="controls">

                    <select name="category_id">

                        <option value="">
                            -- All Categories --
                        </option>

                        <?php
                        $category_query = mysqli_query(
                            $conn,
                            "SELECT * FROM category ORDER BY classname ASC"
                        );

                        while ($category_row = mysqli_fetch_array($category_query)) {
                        ?>

                            <option value="<?php echo $category_row['category_id']; ?>">

                                <?php
                                echo $category_row['classname'];
                                ?>

                            </option>

                        <?php } ?>

                    </select>

                </div>
            </div>


            <!-- Search Button -->
            <div class="control-group">

                <div class="controls">

                    <button type="submit" class="btn btn-warning">

                        <i class="icon-search"></i>
                        Search Books

                    </button>

                </div>

            </div>

        </form>

    </div>


    <div class="modal-footer">

        <button class="btn"
                data-dismiss="modal"
                aria-hidden="true">

            Close

        </button>

    </div>

</div>
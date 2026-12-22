<?php include('header.php'); ?>
<?php include('session.php'); ?>
<?php include('navbar.php'); ?>

<div class="container">
        <div class="row">

            <div class="span12">

                <div class="alert alert-info">

                    <strong>
                        <i class="icon-plus icon-large"></i>
                        &nbsp;Add Book Request
                    </strong>

                </div>


                <p>

                    <a href="book_requests.php"
                       class="btn btn-default">

                        <i class="icon-arrow-left"></i>
                        Back to Book Requests

                    </a>

                </p>


                <form class="form-horizontal"
                      method="POST"
                      action="save_book_request.php">


                    <!-- MEMBER -->

                    <div class="control-group">

                        <label class="control-label">
                            Member
                        </label>

                        <div class="controls">

                            <select name="member_id"
                                    class="chzn-select"
                                    required>

                                <option value="">
                                    Select Member
                                </option>

                                <?php

                                $member_query = mysqli_query(
                                    $conn,
                                    "SELECT * FROM member
                                     WHERE status != 'Inactive'
                                     ORDER BY firstname ASC"
                                ) or die(mysqli_error($conn));

                                while (
                                    $member_row =
                                    mysqli_fetch_array($member_query)
                                ) {

                                ?>

                                    <option value="<?php
                                        echo $member_row['member_id'];
                                    ?>">

                                        <?php
                                        echo $member_row['firstname']
                                            . " "
                                            . $member_row['lastname'];
                                        ?>

                                    </option>

                                <?php } ?>

                            </select>

                        </div>

                    </div>


                    <!-- BOOK TITLE -->

                    <div class="control-group">

                        <label class="control-label">
                            Book Title
                        </label>

                        <div class="controls">

                            <input type="text"
                                   name="book_title"
                                   placeholder="Requested Book Title"
                                   required>

                        </div>

                    </div>


                    <!-- AUTHOR -->

                    <div class="control-group">

                        <label class="control-label">
                            Author
                        </label>

                        <div class="controls">

                            <input type="text"
                                   name="author"
                                   placeholder="Author Name">

                        </div>

                    </div>


                    <!-- ISBN -->

                    <div class="control-group">

                        <label class="control-label">
                            ISBN
                        </label>

                        <div class="controls">

                            <input type="text"
                                   name="isbn"
                                   placeholder="ISBN">

                        </div>

                    </div>


                    <!-- PUBLISHER -->

                    <div class="control-group">

                        <label class="control-label">
                            Publisher
                        </label>

                        <div class="controls">

                            <input type="text"
                                   name="publisher_name"
                                   placeholder="Publisher Name">

                        </div>

                    </div>


                    <!-- REASON -->

                    <div class="control-group">

                        <label class="control-label">
                            Reason
                        </label>

                        <div class="controls">

                            <textarea name="reason"
                                      rows="4"
                                      placeholder="Why is this book required?"
                                      required></textarea>

                        </div>

                    </div>


                    <!-- SAVE -->

                    <div class="control-group">

                        <div class="controls">

                            <button type="submit"
                                    name="submit"
                                    class="btn btn-success">

                                <i class="icon-save"></i>
                                Submit Book Request

                            </button>

                        </div>

                    </div>


                </form>

            </div>

        </div>

    </div>

</div>

<?php include('footer.php'); ?>
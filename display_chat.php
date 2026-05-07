<div class="chat-box" id="chatBox">

<?php while ($row = mysqli_fetch_assoc($result)) : ?>

    <?php if ($row['sender'] == $me): ?>
        <div class="chat outgoing">
            <div class="details">
                <p><?= $row['message'] ?></p>
            </div>
        </div>
    <?php else: ?>
        <div class="chat incoming">
            <div class="details">
                <p><?= $row['message'] ?></p>
            </div>
        </div>
    <?php endif; ?>

<?php endwhile; ?>

</div>
<?php
$id = $data['id'];
$values = $data['values'];
$action = '/MotorcycleRentalSystem/public/customers';
if ($id) {
    $action = $action . '/' . $id;
}
?>
<div class="ui segment">
    <h2 class="ui header">
        <i class="user icon"></i>
        <div class="content">
            <?= $id ? 'Edit Customer #' . htmlspecialchars($id) : 'Add New Customer' ?>
            <div class="sub header">All fields are required.</div>
        </div>
    </h2>

    <?php if ($data['error']): ?>
        <div class="ui negative message">
            <div class="header">Error</div>
            <p><?= htmlspecialchars($data['error']) ?></p>
        </div>
    <?php endif; ?>

    <form class="ui form" method="post" action="<?= htmlspecialchars($action) ?>">
        <?php if ($id): ?>
            <input type="hidden" name="_method" value="PUT">
        <?php endif; ?>

        <div class="two fields">
            <div class="field">
                <label for="forename">Forename</label>
                <input type="text" id="forename" name="forename" maxlength="20" required
                    value="<?= htmlspecialchars($values['forename']) ?>">
            </div>
            <div class="field">
                <label for="surname">Surname</label>
                <input type="text" id="surname" name="surname" maxlength="20" required
                    value="<?= htmlspecialchars($values['surname']) ?>">
            </div>
        </div>

        <div class="two fields">
            <div class="field">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" maxlength="50" required
                    value="<?= htmlspecialchars($values['email']) ?>">
            </div>
            <div class="field">
                <label for="licenceNo">Licence number</label>
                <input type="text" id="licenceNo" name="licenceNo" maxlength="9" inputmode="numeric" required
                    value="<?= htmlspecialchars($values['licenceNo']) ?>">
            </div>
        </div>

        <div class="field">
            <label for="status">Status</label>
            <select id="status" name="status">
                <option value="A" <?php if ($values['status'] != 'I') echo 'selected'; ?>>Active</option>
                <option value="I" <?php if ($values['status'] == 'I') echo 'selected'; ?>>Inactive</option>
            </select>
        </div>

        <button class="ui primary button" type="submit">
            <i class="save icon"></i> <?= $id ? 'Save Changes' : 'Add Customer' ?>
        </button>
        <a href="/MotorcycleRentalSystem/public/customers" class="ui button">Cancel</a>
    </form>
</div>

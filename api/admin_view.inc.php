<?php

// Sadece yetkisi olanlar bu sayfaya erişebilir. Bunun denetimi için config_auth.inc.php dosyası çağırılır.
require_once "../includes/config_auth.inc.php";

function render_users_table(array $users): void {
    ?>
    <table class="table table-striped">
        <thead class="table-dark">
            <tr>
                    <th>Kullanıcı Adı</th>
                    <th>E-posta</th>
                    <th >Yetki</th>
                    <th>Oluşturma Tarihi</th>
                    <th></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $user): ?>
                <tr>
                    <td><?php echo htmlspecialchars($user['username']); ?></td>
                    <td><?php echo htmlspecialchars($user['email']); ?></td>
                    <td><?php echo htmlspecialchars($user['isadmin']) ? 'Yönetici' : 'Personel'; ?></td>
                    <td><?php echo htmlspecialchars($user['created_at']); ?></td>
                    <td>
                        <button 
                            type="button" 
                            class="btn btn-outline btn-sm btn-warning" 
                            data-bs-toggle="modal" 
                            data-bs-target="#editUserModal" 
                            data-user-id="<?php echo htmlspecialchars($user['id']); ?>"
                            data-username="<?php echo htmlspecialchars($user['username']); ?>"
                            data-email="<?php echo htmlspecialchars($user['email']); ?>"
                            data-isadmin="<?php echo htmlspecialchars($user['isadmin'])?>"
                        >
                        <i class="fa fa-pencil"></i>
                        </button>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php
}

function render_product_categories(array $categories): void {
    ?>
    <div class="list-group">
        <?php foreach ($categories as $category): ?>
            <button
                type="button"
                class="list-group-item list-group-item-action category-btn" 
                data-category-id="<?php echo htmlspecialchars($category['category_id']); ?>"
                data-category-name="<?php echo htmlspecialchars($category['category_name']); ?>"
                data-category-description="<?php echo htmlspecialchars($category['category_description']); ?>"
                data-category-sort-order="<?php echo htmlspecialchars($category['sort_order'])?>"
                >
                <?php echo htmlspecialchars($category['category_name']); ?>
            </button>
        <?php endforeach; ?>
    </div>
    <?php
}


<?php

// @formatter:off
// phpcs:ignoreFile
/**
 * A helper file for your Eloquent Models
 * Copy the phpDocs from this file to the correct Model,
 * And remove them from this file, to prevent double declarations.
 *
 * @author Barry vd. Heuvel <barryvdh@gmail.com>
 */


namespace App\Models{
/**
 * @property int $id
 * @property string $order_number
 * @property string $material
 * @property string $plant
 * @property string $product
 * @property numeric $quantity
 * @property string $uom
 * @property \Illuminate\Support\Carbon $date_production
 * @property string $status
 * @property string|null $batch_number
 * @property string|null $expired_date
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Database\Factories\BatchOrderFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BatchOrder newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BatchOrder newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BatchOrder query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BatchOrder whereBatchNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BatchOrder whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BatchOrder whereDateProduction($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BatchOrder whereExpiredDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BatchOrder whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BatchOrder whereMaterial($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BatchOrder whereOrderNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BatchOrder wherePlant($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BatchOrder whereProduct($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BatchOrder whereQuantity($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BatchOrder whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BatchOrder whereUom($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BatchOrder whereUpdatedAt($value)
 */
	class BatchOrder extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string|null $production_date
 * @property string $order
 * @property string|null $material
 * @property string|null $product
 * @property string|null $in_coming
 * @property numeric $total_qty
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DocumentOrder newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DocumentOrder newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DocumentOrder query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DocumentOrder whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DocumentOrder whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DocumentOrder whereInComing($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DocumentOrder whereMaterial($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DocumentOrder whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DocumentOrder whereProduct($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DocumentOrder whereProductionDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DocumentOrder whereTotalQty($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DocumentOrder whereUpdatedAt($value)
 */
	class DocumentOrder extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $issue_number
 * @property string $warehouse
 * @property string|null $vehicle_code
 * @property string|null $license_plate
 * @property string $issue_date
 * @property string|null $notes
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\GoodIssueItem> $items
 * @property-read int|null $items_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GoodIssue newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GoodIssue newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GoodIssue query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GoodIssue whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GoodIssue whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GoodIssue whereIssueDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GoodIssue whereIssueNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GoodIssue whereLicensePlate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GoodIssue whereNotes($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GoodIssue whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GoodIssue whereVehicleCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GoodIssue whereWarehouse($value)
 */
	class GoodIssue extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $good_issue_id
 * @property string $material_name
 * @property string|null $batch
 * @property string|null $location
 * @property numeric $qty
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\GoodIssue $goodIssue
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GoodIssueItem newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GoodIssueItem newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GoodIssueItem query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GoodIssueItem whereBatch($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GoodIssueItem whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GoodIssueItem whereGoodIssueId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GoodIssueItem whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GoodIssueItem whereLocation($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GoodIssueItem whereMaterialName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GoodIssueItem whereQty($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GoodIssueItem whereUpdatedAt($value)
 */
	class GoodIssueItem extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $gr_number
 * @property string|null $order_reference
 * @property string|null $production_date
 * @property string|null $delivery_date
 * @property string|null $posting_date
 * @property string|null $vehicle_code
 * @property string|null $license_plate
 * @property string|null $driver_name
 * @property string|null $warehouse
 * @property string|null $material_document
 * @property string|null $logistic_pic
 * @property numeric|null $temperature_1
 * @property numeric|null $temperature_2
 * @property numeric|null $temperature_3
 * @property string|null $remarks
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\GoodReceiptItem> $items
 * @property-read int|null $items_count
 * @method static \Database\Factories\GoodReceiptFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GoodReceipt newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GoodReceipt newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GoodReceipt query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GoodReceipt whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GoodReceipt whereDeliveryDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GoodReceipt whereDriverName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GoodReceipt whereGrNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GoodReceipt whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GoodReceipt whereLicensePlate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GoodReceipt whereLogisticPic($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GoodReceipt whereMaterialDocument($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GoodReceipt whereOrderReference($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GoodReceipt wherePostingDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GoodReceipt whereProductionDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GoodReceipt whereRemarks($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GoodReceipt whereTemperature1($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GoodReceipt whereTemperature2($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GoodReceipt whereTemperature3($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GoodReceipt whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GoodReceipt whereVehicleCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GoodReceipt whereWarehouse($value)
 */
	class GoodReceipt extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $good_receipt_id
 * @property string|null $product
 * @property string|null $material_name
 * @property numeric $qty
 * @property string|null $location
 * @property string|null $batch
 * @property numeric|null $temperature
 * @property string|null $expired_date
 * @property string|null $remarks
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\GoodReceipt $goodReceipt
 * @method static \Database\Factories\GoodReceiptItemFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GoodReceiptItem newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GoodReceiptItem newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GoodReceiptItem query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GoodReceiptItem whereBatch($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GoodReceiptItem whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GoodReceiptItem whereExpiredDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GoodReceiptItem whereGoodReceiptId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GoodReceiptItem whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GoodReceiptItem whereLocation($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GoodReceiptItem whereMaterialName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GoodReceiptItem whereProduct($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GoodReceiptItem whereQty($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GoodReceiptItem whereRemarks($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GoodReceiptItem whereTemperature($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GoodReceiptItem whereUpdatedAt($value)
 */
	class GoodReceiptItem extends \Eloquent {}
}

namespace App\Models{
/**
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Material newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Material newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Material query()
 */
	class Material extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $order_number
 * @property string $material
 * @property string $plant
 * @property string|null $product
 * @property numeric $in_coming
 * @property string $uom
 * @property string $date_production
 * @property string|null $ppic_number
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseOrder newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseOrder newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseOrder query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseOrder whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseOrder whereDateProduction($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseOrder whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseOrder whereInComing($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseOrder whereMaterial($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseOrder whereOrderNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseOrder wherePlant($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseOrder wherePpicNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseOrder whereProduct($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseOrder whereUom($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseOrder whereUpdatedAt($value)
 */
	class PurchaseOrder extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $name
 * @property string $display_name
 * @property string|null $description
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\User> $users
 * @property-read int|null $users_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role whereDisplayName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role whereUpdatedAt($value)
 */
	class Role extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $employee_id
 * @property string $name
 * @property string $email
 * @property string $password
 * @property int $role_id
 * @property string $department
 * @property string $position
 * @property string|null $phone
 * @property string|null $avatar
 * @property bool $is_active
 * @property string|null $remember_token
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection<int, \Illuminate\Notifications\DatabaseNotification> $notifications
 * @property-read int|null $notifications_count
 * @property-read \App\Models\Role $role
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Laravel\Sanctum\PersonalAccessToken> $tokens
 * @property-read int|null $tokens_count
 * @method static \Database\Factories\UserFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereAvatar($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereDepartment($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmployeeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereIsActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User wherePhone($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User wherePosition($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereRememberToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereRoleId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereUpdatedAt($value)
 */
	class User extends \Eloquent {}
}


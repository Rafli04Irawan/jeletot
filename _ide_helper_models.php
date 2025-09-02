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
 * Class Asset
 *
 * @property int $id
 * @property int $id_cabang
 * @property string $inventaris
 * @property \Illuminate\Support\Carbon $tanggal_dibutuhkan
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read Cabang $cabang
 * @mixin IdeHelperAsset
 * @property int $disetujui_admin
 * @property int $disetujui_pimcab
 * @property int $admin_approved
 * @property int $pimcab_approved
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Asset newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Asset newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Asset query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Asset whereAdminApproved($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Asset whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Asset whereDisetujuiAdmin($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Asset whereDisetujuiPimcab($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Asset whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Asset whereIdCabang($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Asset whereInventaris($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Asset wherePimcabApproved($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Asset whereTanggalDibutuhkan($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Asset whereUpdatedAt($value)
 */
	class Asset extends \Illuminate\Database\Eloquent\Model {}
}

namespace App\Models{
/**
 * Class Cabang
 *
 * @property int $id
 * @property string $nama
 * @property string $lokasi
 * @mixin IdeHelperCabang
 * @property string|null $alamat
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Asset> $assets
 * @property-read int|null $assets_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Asset> $koperasi
 * @property-read int|null $koperasi_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Cabang newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Cabang newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Cabang query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Cabang whereAlamat($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Cabang whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Cabang whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Cabang whereNama($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Cabang whereUpdatedAt($value)
 */
	class Cabang extends \Illuminate\Database\Eloquent\Model {}
}

namespace App\Models{
/**
 * @mixin IdeHelperKoperasi
 * @property int $id
 * @property int $nik
 * @property string $nama
 * @property string $keperluan
 * @property string $id_cabang
 * @property int $pinjaman
 * @property int $simpanan
 * @property int $lama_angsuran
 * @property int $angsuran_pokok
 * @property int $potongan
 * @property int $rekening
 * @property string $nama_rek
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property int $pimcab_approved
 * @property int $admin_approved
 * @property-read \App\Models\Cabang $cabang
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Koperasi newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Koperasi newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Koperasi query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Koperasi whereAdminApproved($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Koperasi whereAngsuranPokok($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Koperasi whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Koperasi whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Koperasi whereIdCabang($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Koperasi whereKeperluan($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Koperasi whereLamaAngsuran($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Koperasi whereNama($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Koperasi whereNamaRek($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Koperasi whereNik($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Koperasi wherePimcabApproved($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Koperasi wherePinjaman($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Koperasi wherePotongan($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Koperasi whereRekening($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Koperasi whereSimpanan($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Koperasi whereUpdatedAt($value)
 */
	class Koperasi extends \Illuminate\Database\Eloquent\Model {}
}

namespace App\Models{
/**
 * @mixin IdeHelperPermission
 * @property int $id
 * @property string $name
 * @property string $guard_name
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Permission newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Permission newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Permission query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Permission whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Permission whereGuardName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Permission whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Permission whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Permission whereUpdatedAt($value)
 */
	class Permission extends \Illuminate\Database\Eloquent\Model {}
}

namespace App\Models{
/**
 * @mixin IdeHelperRole
 * @property int $id
 * @property string $name
 * @property string $guard_name
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Permission\Models\Permission> $permissions
 * @property-read int|null $permissions_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\User> $users
 * @property-read int|null $users_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role permission($permissions, $without = false)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role whereGuardName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role withoutPermission($permissions)
 */
	class Role extends \Illuminate\Database\Eloquent\Model {}
}

namespace App\Models{
/**
 * @mixin IdeHelperTunjangan
 * @property int $id
 * @property string $name
 * @property string $nik
 * @property int $no_rekening
 * @property string $nama_rekening
 * @property string $jenis
 * @property string $keterangan
 * @property int $nominal
 * @property int $admin_approved
 * @property int $pimcab_approved
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Tunjangan newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Tunjangan newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Tunjangan query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Tunjangan whereAdminApproved($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Tunjangan whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Tunjangan whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Tunjangan whereJenis($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Tunjangan whereKeterangan($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Tunjangan whereNamaRekening($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Tunjangan whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Tunjangan whereNik($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Tunjangan whereNoRekening($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Tunjangan whereNominal($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Tunjangan wherePimcabApproved($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Tunjangan whereUpdatedAt($value)
 */
	class Tunjangan extends \Illuminate\Database\Eloquent\Model {}
}

namespace App\Models{
/**
 * App\Models\User
 *
 * @property int $id
 * @property string $name
 * @property string $email
 * @property \Illuminate\Support\Carbon|null $email_verified_at
 * @property string $password
 * @property string|null $remember_token
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * 
 * --- Spatie Permission Helper Methods ---
 * @method bool hasRole(string|array $roles, ?string $guard = null)
 * @method bool hasAnyRole(string|array $roles, ?string $guard = null)
 * @method bool hasAllRoles(array|string $roles, ?string $guard = null)
 * @method bool hasPermissionTo(string $permission, ?string $guardName = null)
 * @method \Illuminate\Database\Eloquent\Relations\MorphToMany roles()
 * @method \Illuminate\Support\Collection getRoleNames()
 * @method $this assignRole(...$roles)
 * @method $this removeRole(string $role)
 * @method $this syncRoles(...$roles)
 * @property string|null $username
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection<int, \Illuminate\Notifications\DatabaseNotification> $notifications
 * @property-read int|null $notifications_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Permission\Models\Permission> $permissions
 * @property-read int|null $permissions_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Permission\Models\Role> $roles
 * @property-read int|null $roles_count
 * @method static \Database\Factories\UserFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User permission($permissions, $without = false)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User role($roles, $guard = null, $without = false)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmailVerifiedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereRememberToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereUsername($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User withoutPermission($permissions)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User withoutRole($roles, $guard = null)
 */
	class User extends \Illuminate\Database\Eloquent\Model {}
}


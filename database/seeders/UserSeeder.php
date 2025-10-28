<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserSeeder extends Seeder
{

        /**
     * List of applications to add.
     */
private $permissions = [
    ['ar' => 'الرئيسية', 'en' => 'Dashboard'],

    ['ar' => 'العملاء', 'en' => 'Clients'],
    
    ['ar' => 'اضافة عميل', 'en' => 'Create Client'],
    ['ar' => 'تعديل عميل', 'en' => 'Edit Client'],
    ['ar' => 'حذف عميل', 'en' => 'Delete Client'],
    
    ['ar' => 'العملاء عرض الشركة', 'en' => 'Clients View Client Name'],
    ['ar' => 'العملاء عرض الشركة', 'en' => 'Clients View Company'],
    ['ar' => 'العملاء عرض الحقول ', 'en' => 'Clients View Field'],
    ['ar' => 'العملاء عرض تحميل يس في', 'en' => 'Clients View Cv Upload'],
    ['ar' => 'العملاء اكشن', 'en' => 'Clients View Actions'],


    ['ar' => 'العمال', 'en' => 'Workers'],

    ['ar' => 'اضافة عامل ', 'en' => 'Create Worker'],
    ['ar' => ' تعديل عامل', 'en' => 'Edit Worker'],
    ['ar' => 'حذف عامل', 'en' => 'Delete Worker'],
    ['ar' => 'استعراض عامل', 'en' => 'Show Worker'],
    ['ar' => ' تصدير العمال ', 'en' => 'Import Worker'],
    ['ar' => 'العملاء', 'en' => 'Workers View Worker Name'],
    ['ar' => 'العملاء', 'en' => 'Workers View Position'],
    ['ar' => 'العملاء', 'en' => 'Workers View Accommodation'],
    ['ar' => 'العملاء', 'en' => 'Workers View Igama Number'],
    ['ar' => 'العملاء', 'en' => 'Workers View Igama Date'],
    ['ar' => 'العملاء', 'en' => 'Workers View Igama Status'],
    ['ar' => 'العملاء', 'en' => 'Workers View Cv File'],
    ['ar' => 'العملاء', 'en' => 'Workers View Profile Image'],
    ['ar' => 'العملاء', 'en' => 'Workers View Actions'],



    ['ar' => 'الطلبات', 'en' => 'Orders'],

    ['ar' => 'اضافة طلب', 'en' => 'Create Order'],
    ['ar' => 'تعديل طلب', 'en' => 'Edit Order'],
    ['ar' => 'حذف طلب', 'en' => 'Delete Order'],
    ['ar' => 'تغيير حالة طلب', 'en' => 'Show Order'],
    ['ar' => 'الطلبات', 'en' => 'Orders View Serial Number'],
    ['ar' => 'الطلبات', 'en' => 'Orders View Client Name'],
    ['ar' => 'الطلبات', 'en' => 'Orders View Company Name'],
    ['ar' => 'الطلبات', 'en' => 'Orders View Order Location'],
    ['ar' => 'الطلبات', 'en' => 'Orders View Quantity'],
    ['ar' => 'الطلبات', 'en' => 'Orders View Nationality'],
    ['ar' => 'الطلبات', 'en' => 'Orders View Salary'],
    ['ar' => 'الطلبات', 'en' => 'Orders View Position'],
    ['ar' => 'الطلبات', 'en' => 'Orders View Date'],
    ['ar' => 'الطلبات', 'en' => 'Orders View Status'],
    ['ar' => 'الطلبات', 'en' => 'Orders View Price'],
    ['ar' => 'الطلبات', 'en' => 'Orders View Paid'],
    ['ar' => 'الطلبات', 'en' => 'Orders View Remaining'],
    ['ar' => 'الطلبات', 'en' => 'Orders View Actions'],




    ['ar' => 'الطلبات', 'en' => 'Order Payments'],

    ['ar' => 'عرض سداد طلبات', 'en' => 'Show Order Payment'],
    ['ar' => ' سداد طلبات', 'en' => 'Add Order Payment'],
    ['ar' => ' حذف سداد طلبات', 'en' => 'Delete Order Payment'],
    ['ar' => 'الطلبات', 'en' => 'Orders Payment View Payment'],
    ['ar' => 'الطلبات', 'en' => 'Orders Payment View Payment Type'],
    ['ar' => 'الطلبات', 'en' => 'Orders Payment View Payment Date'],
    ['ar' => 'الطلبات', 'en' => 'Orders Payment View Download Receipt'],
    ['ar' => 'الطلبات', 'en' => 'Orders Payment View Actions'],


    ['ar' => ' الطلبات المكتملة ', 'en' => 'Order Completions'],

    ['ar' => ' الطلبات المكتملة ', 'en' => 'Order Completions Change Status'],
    ['ar' => ' الطلبات المكتملة ', 'en' => 'Order Completions Back'],
    ['ar' => ' الطلبات المكتملة ', 'en' => 'Order Completions View Serial Number'],
    ['ar' => ' الطلبات المكتملة ', 'en' => 'Order Completions View Client Name'],
    ['ar' => ' الطلبات المكتملة ', 'en' => 'Order Completions View Company'],
    ['ar' => ' الطلبات المكتملة ', 'en' => 'Order Completions View Order Location'],
    ['ar' => ' الطلبات المكتملة ', 'en' => 'Order Completions View Completion Date'],
    ['ar' => ' الطلبات المكتملة ', 'en' => 'Order Completions View Total Paid'],
    ['ar' => ' الطلبات المكتملة ', 'en' => 'Order Completions View Actions'],


    ['ar' => ' الطلبات المعلقة ', 'en' => 'Order Pendings'],

    ['ar' => ' الطلبات المكتملة ', 'en' => 'Order Pendings Change Status'],
    ['ar' => ' الطلبات المكتملة ', 'en' => 'Order Pendings New Payment'],
    ['ar' => ' الطلبات المكتملة ', 'en' => 'Order Pendings Back'],
    ['ar' => ' الطلبات المكتملة ', 'en' => 'Order Pendings View Serial Number'],
    ['ar' => ' الطلبات المكتملة ', 'en' => 'Order Pendings View Client Name'],
    ['ar' => ' الطلبات المكتملة ', 'en' => 'Order Pendings View Company'],
    ['ar' => ' الطلبات المكتملة ', 'en' => 'Order Pendings View Order Location'],
    ['ar' => ' الطلبات المكتملة ', 'en' => 'Order Pendings View Reason'],
    ['ar' => ' الطلبات المكتملة ', 'en' => 'Order Pendings View Pending Date'],
    ['ar' => ' الطلبات المكتملة ', 'en' => 'Order Pendings View Actions'],



    ['ar' => ' الطلبات المرفوضة ', 'en' => 'Order Refunds'],

    ['ar' => ' الطلبات المكتملة ', 'en' => 'Order Refunds Change Status'],
    ['ar' => ' الطلبات المكتملة ', 'en' => 'Order Refunds Show Order'],
    ['ar' => ' الطلبات المكتملة ', 'en' => 'Order Refunds Back'],
    ['ar' => ' الطلبات المرفوضة ', 'en' => 'Order Refunds View Serial Number'],
    ['ar' => ' الطلبات المرفوضة ', 'en' => 'Order Refunds View Client name'],
    ['ar' => ' الطلبات المرفوضة ', 'en' => 'Order Refunds View Refund Date'],
    ['ar' => ' الطلبات المرفوضة ', 'en' => 'Order Refunds View Refund Reason'],
    ['ar' => ' الطلبات المرفوضة ', 'en' => 'Order Refunds View IBAN Number'],
    ['ar' => ' الطلبات المرفوضة ', 'en' => 'Order Refunds View Bank Name'],
    ['ar' => ' الطلبات المرفوضة ', 'en' => 'Order Refunds View Download Refund File'],
    ['ar' => ' الطلبات المكتملة ', 'en' => 'Order Refunds View Actions'],





    ['ar' => 'المقابلات', 'en' => 'Interviews'],
    ['ar' => 'اضافة مقابلة', 'en' => 'Create Interview'],
    ['ar' => 'تعديل مقابلة', 'en' => 'Edit Interview'],
    ['ar' => 'حذف مقابلة', 'en' => 'Delete Interview'],

    ['ar' => 'المقابلات', 'en' => 'Interviews View Serial Number'],
    ['ar' => 'المقابلات', 'en' => 'Interviews View Client Name'],
    ['ar' => 'المقابلات', 'en' => 'Interviews View Date'],
    ['ar' => 'المقابلات', 'en' => 'Interviews View Time'],
    ['ar' => 'المقابلات', 'en' => 'Interviews View Location/Link'],
    ['ar' => 'المقابلات', 'en' => 'Interviews View Choice'],
    ['ar' => 'المقابلات', 'en' => 'Interviews View Type'],
    ['ar' => 'المقابلات', 'en' => 'Interviews View Actions'],





    

    ['ar' => 'التقييم', 'en' => 'Ratings'],
    
    ['ar' => 'التقييم', 'en' => 'Edit Rating'],
    ['ar' => 'التقييم', 'en' => 'Ratings View Serial Number'],
    ['ar' => 'التقييم', 'en' => 'Ratings View Client Name'],
    ['ar' => 'التقييم', 'en' => 'Ratings View Company Name'],
    ['ar' => 'التقييم', 'en' => 'Ratings View Required Number'],
    ['ar' => 'التقييم', 'en' => 'Ratings View Accepted'],
    ['ar' => 'التقييم', 'en' => 'Ratings View Rejected'],
    ['ar' => 'التقييم', 'en' => 'Ratings View Waiting'],
    ['ar' => 'التقييم', 'en' => 'Ratings View Actions'],




    ['ar' => 'المقبولين', 'en' => 'Accepteds'],
    
    ['ar' => 'التقييم', 'en' => 'Back Accepted'],
    ['ar' => 'التقييم', 'en' => 'Accepteds View Serial Number'],
    ['ar' => 'التقييم', 'en' => 'Accepteds View Client Name'],
    ['ar' => 'التقييم', 'en' => 'Accepteds View Company Name'],
    ['ar' => 'التقييم', 'en' => 'Accepteds View Total Accepted'],
    ['ar' => 'التقييم', 'en' => 'Accepteds View Actions'],


    ['ar' => 'المرفوضين', 'en' => 'Rejecteds'],

    ['ar' => 'التقييم', 'en' => 'Back Rejected'],
    ['ar' => 'التقييم', 'en' => 'Rejecteds View Serial Number'],
    ['ar' => 'التقييم', 'en' => 'Rejecteds View Client Name'],
    ['ar' => 'التقييم', 'en' => 'Rejecteds View Company Name'],
    ['ar' => 'التقييم', 'en' => 'Rejecteds View Total Rejected'],
    ['ar' => 'التقييم', 'en' => 'Rejecteds View Actions'],

    ['ar' => 'التعاقدات', 'en' => 'Employment Contracts'],
    ['ar' => 'التقييم', 'en' => 'Edit Employment Contracts'],
    ['ar' => 'التقييم', 'en' => 'Employment Contracts View Serial Number'],
    ['ar' => 'التقييم', 'en' => 'Employment Contracts View Client Name'],
    ['ar' => 'التقييم', 'en' => 'Employment Contracts View Company Name'],
    ['ar' => 'التقييم', 'en' => 'Employment Contracts View Required Number'],
    ['ar' => 'التقييم', 'en' => 'Employment Contracts View Number Of Contracted Workers'],
    ['ar' => 'التقييم', 'en' => 'Employment Contracts View Actions'],





    ['ar' => 'العقود', 'en' => 'Contracts'],
    ['ar' => 'انهاء عقد ', 'en' => 'End Contracts'],
    ['ar' => 'حذف عقد', 'en' => 'Delete Contracts'],
    ['ar' => 'التقييم', 'en' => 'Contracts View Serial Number'],
    ['ar' => 'التقييم', 'en' => 'Contracts View Worker Name'],
    ['ar' => 'التقييم', 'en' => 'Contracts View Client Name'],
    ['ar' => 'التقييم', 'en' => 'Contracts View Company Name'],
    ['ar' => 'التقييم', 'en' => 'Contracts View Salary'],
    ['ar' => 'التقييم', 'en' => 'Contracts View Contract Date'],
    ['ar' => 'التقييم', 'en' => 'Contracts View Contract End Date'],
    ['ar' => 'التقييم', 'en' => 'Contracts View Actions'],


    ['ar' => 'التقارير ', 'en' => 'Reports'],

    ['ar' => 'تقرير الطلبات', 'en' => 'Reports Order'],
    ['ar' => 'تقرير تفاصيل الطلبات', 'en' => 'Reports Order Details'],
    ['ar' => 'تقريرالدفع', 'en' => 'Reports Order Payments'],
    ['ar' => 'تقرير المقابلات', 'en' => 'Reports Interview'],
    ['ar' => 'تقرير تفاصيل المقابلات ', 'en' => 'Reports Interviewre Details'],
    ['ar' => 'تقرير العمال', 'en' => 'Reports Worker'],
    ['ar' => 'تقرير المقبوليين', 'en' => 'Reports Acceptance'],
    ['ar' => 'تقرير المرفوضيين', 'en' => 'Reports Rejection'],
    ['ar' => 'تقرير العقود', 'en' => 'Reports Contract'],


    ['ar' => 'المستخدمين', 'en' => 'Users'],
    ['ar' => 'اضافة مستخدم', 'en' => 'Create User'],
    ['ar' => 'تعديل مستخدم', 'en' => 'Edit User'],
    ['ar' => 'حذف مستخدم', 'en' => 'Delete User'],
    ['ar' => 'استعراض مستخدم', 'en' => 'Show User'],

    ['ar' => 'استعراض مستخدم', 'en' => 'Users View User Name'],
    ['ar' => 'استعراض مستخدم', 'en' => 'Users View Email'],
    ['ar' => 'استعراض مستخدم', 'en' => 'Users View User Group'],
    ['ar' => 'استعراض مستخدم', 'en' => 'Users View Actions'],


    


    ['ar' => 'قائمة مجموعات المستخدميين', 'en' => 'Roles'],
    
    ['ar' => 'اضافة مجموعه', 'en' => 'Create Roles'],
    ['ar' => 'تعديل مجموعه', 'en' => 'Edit Roles'],
    ['ar' => 'حذف مجموعه', 'en' => 'Delete Roles'],
    ['ar' => 'استعراض مجموعه', 'en' => 'Show Roles'],
    ['ar' => 'استعراض مستخدم', 'en' => 'Roles View Group Name'],
    ['ar' => 'استعراض مستخدم', 'en' => 'Roles View Actions'],


    ['ar' => 'جداول داخلية', 'en' => 'Internal Tables'],

    ['ar' => 'جداول داخلية', 'en' => 'Igama'],

    ['ar' => 'اضافة مجموعه', 'en' => 'Create Igama'],
    ['ar' => 'تعديل مجموعه', 'en' => 'Edit Igama'],
    ['ar' => 'حذف مجموعه', 'en' => 'Delete Igama'],
    ['ar' => 'استعراض مستخدم', 'en' => 'Igama View Igam status Name'],
    ['ar' => 'استعراض مستخدم', 'en' => 'Igama View Actions'],
    
    ['ar' => 'جداول داخلية', 'en' => 'Postions'],

    ['ar' => 'اضافة مجموعه', 'en' => 'Create Postions'],
    ['ar' => 'تعديل مجموعه', 'en' => 'Edit Postions'],
    ['ar' => 'حذف مجموعه', 'en' => 'Delete Postions'],
    ['ar' => 'استعراض مستخدم', 'en' => 'Postions View Postion Name'],
    ['ar' => 'استعراض مستخدم', 'en' => 'Postions View Actions'],

    ['ar' => 'جداول داخلية', 'en' => 'How Know Us'],

    ['ar' => 'اضافة مجموعه', 'en' => 'Create How Know Us'],
    ['ar' => 'تعديل مجموعه', 'en' => 'Edit How Know Us'],
    ['ar' => 'حذف مجموعه', 'en' => 'Delete How Know Us'],
    ['ar' => 'استعراض مستخدم', 'en' => 'How Know Us View Postion Name'],
    ['ar' => 'استعراض مستخدم', 'en' => 'How Know Us View Actions'],



];


    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('users')->delete();

        foreach ($this->permissions as $permission) {
            Permission::create(['name' => $permission['en']]);
        }

        // Create admin User and assign the role to him.
        $user = User::create([
            'name' => 'admin admin',
            'email' => 'admin@y.com',
            'password' => hash::make('admin'),
        ]);

        // $role = Role::create(['name' => 'Admin']);
        $adminRole = Role::create(['name' => 'admin']);
        // $userRole = Role::create(['name' => 'user']);

        $permissions = Permission::pluck('id', 'id')->all();

        $adminRole->syncPermissions($permissions);
        // $userRole->syncPermissions($permissions);


        $user->assignRole([$adminRole->id]);    
        // $user->assignRole([$userRole->id]);    

    }
}

<?php
// Role, route and form allowlists. The browser never supplies SQL identifiers.
const WORKSPACES = [
    'admin'    => ['users','categories'],
    'manager'  => ['products','suppliers','queue'],
    'seller'   => ['sales','clients','queue'],
    'customer' => ['orders','addresses'],
];
const TITLES = [
    'users'=>'Users', 'categories'=>'Categories', 'products'=>'Products', 'suppliers'=>'Suppliers',
    'sales'=>'Sales', 'clients'=>'Clients', 'orders'=>'My orders', 'addresses'=>'Addresses', 'queue'=>'Online orders'
];
const SINGULAR = [
    'users'=>'user', 'categories'=>'category', 'products'=>'product', 'suppliers'=>'supplier',
    'sales'=>'sale', 'clients'=>'client', 'orders'=>'order', 'addresses'=>'address', 'queue'=>'order'
];
const COLUMNS = [
    'users'=>['fullname'=>'Full name', 'email'=>'Email', 'role'=>'Role', 'status'=>'Status'],
    'categories'=>['name'=>'Category','description'=>'Description','items'=>'Products'],
    'suppliers'=>['name'=>'Supplier','phone'=>'Phone','address'=>'Address','items'=>'Products'],
    'products'=>['name'=>'Curtain','category'=>'Category','color'=>'Color','supplier'=>'Supplier','price'=>'Price (Tk)','stock'=>'Stock'],
    'clients'=>['name'=>'Client','phone'=>'Phone','address'=>'Address'],
    'sales'=>['client'=>'Client','product'=>'Curtain','quantity'=>'Qty','total'=>'Total (Tk)','payment'=>'Payment','created_at'=>'Date'],
    'addresses'=>['label'=>'Label','phone'=>'Phone','address'=>'Delivery address'],
    'orders'=>['product'=>'Curtain','quantity'=>'Qty','total'=>'Total (Tk)','delivery'=>'Deliver to','status'=>'Status'],
    'queue'=>['customer'=>'Customer','product'=>'Curtain','quantity'=>'Qty','total'=>'Total (Tk)','status'=>'Status'],
];

// [label, input type, size limit or select options]
function fieldsFor(string $module, bool $editing): array
{
    $name = ['Name','text',100];
    $phone = ['Phone (11 digits)','tel',11];
    $address = ['Address','textarea',240];
    $item = ['Curtain · price per panel','lookup','products'];
    $quantity = ['Quantity','number',1000];
    switch ($module) {
        case 'users':
            $fields = ['fullname'=>['Full name','text',100], 'email'=>['Email','email',180], 'phone'=>$phone];
            if (!$editing) {
                $fields['role'] = ['Role','select',array_keys(WORKSPACES)];
                $fields['password'] = ['Password (8–72 bytes)','password',72];
            }
            $fields['status'] = ['Account status','select',['Active','Pending','Disabled']];
            return $fields;
        case 'categories':
            return ['name'=>['Category name','text',80], 'description'=>['Description','textarea',240]];
        case 'suppliers':
        case 'clients':
            return ['name'=>$name,'phone'=>$phone,'address'=>$address];
        case 'products':
            return ['name'=>$name, 'category_id'=>['Category','lookup','categories'],
                'supplier_id'=>['Supplier','lookup','suppliers'], 'color'=>['Color','text',40],
                'price'=>['Price per panel (Tk)','money',99999999], 'stock'=>['Available panels','number',1000000]];
        case 'sales':
            return ['client_id'=>['Client','lookup','clients'],'product_id'=>$item,'quantity'=>$quantity,
                'payment'=>['Payment method','select',['Cash','Card','Mobile banking']]];
        case 'orders':
            return ['address_id'=>['Delivery address','lookup','addresses'],'product_id'=>$item,'quantity'=>$quantity];
        case 'addresses':
            return ['label'=>['Label (e.g. Home)','text',60],'phone'=>$phone,'address'=>$address];
    }
    throw new DomainException('Unknown form.');
}

function validateFields(array $fields, array $choices): array
{
    $data = [];
    foreach ($fields as $key => [$label,$type,$limit]) {
        $value = $type === 'password' ? getPassword() : getInput($key);
        if ($value === '' || !preg_match('//u', $value) || str_contains($value, "\0")) {
            throw new DomainException("Please provide a valid value for $label.");
        }
        if ($type === 'lookup' && !isset($choices[$key][$value])) {
            throw new DomainException("Choose an available option for $label.");
        }
        if ($type === 'select' && !in_array($value, $limit, true)) {
            throw new DomainException("Choose a valid option for $label.");
        }
        if (in_array($type, ['text','textarea','email','tel'],true) && preg_match_all('/./us',$value) > $limit) {
            throw new DomainException("$label must fit within $limit characters.");
        }
        if ($type === 'tel' && !preg_match('/^[0-9]{11}$/D', $value)) {
            throw new DomainException('Enter exactly 11 digits for the phone number.');
        }
        if ($type === 'email' && validateEmail($value)) {
            throw new DomainException('Enter a valid email address.');
        }
        if ($type === 'password' && validatePassword($value)) {
            throw new DomainException(validatePassword($value));
        }
        if ($type === 'money' && (!preg_match('/^[0-9]{1,8}(\.[0-9]{1,2})?$/D',$value) || $value < 0.01 || $value > $limit)) {
            throw new DomainException('Enter a positive price up to Tk 99,999,999 with at most two decimal places.');
        }
        if ($type === 'number') {
            $min = $key === 'stock' ? 0 : 1;
            if (!ctype_digit($value) || $value < $min || $value > $limit) {
                throw new DomainException("$label must be a whole number from $min to $limit.");
            }
        }
        $data[$key] = $value;
    }
    return $data;
}

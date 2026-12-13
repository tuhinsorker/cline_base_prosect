<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | The following language lines contain the default error messages used by
    | the validator class. Some of these rules have multiple versions such
    | as the size rules. Feel free to tweak each of these messages here.
    |
    */

    'accepted' => ':attribute অবশ্যই গ্রহণ করা হবে।',
    'accepted_if' => ':attribute অবশ্যই গ্রহণ করা হবে যখন :other হল :value।',
    'active_url' => ':attribute একটি বৈধ URL নয়।',
    'after' => ':attribute অবশ্যই :date এর পরে একটি তারিখ হবে।',
    'after_or_equal' => ':attribute অবশ্যই :date এর পরে বা সমান একটি তারিখ হবে।',
    'alpha' => ':attribute শুধুমাত্র অক্ষর থাকতে হবে।',
    'alpha_dash' => ':attribute শুধুমাত্র অক্ষর, সংখ্যা, ড্যাশ এবং আন্ডারস্কোর থাকতে হবে।',
    'alpha_num' => ':attribute শুধুমাত্র অক্ষর এবং সংখ্যা থাকতে হবে।',
    'array' => ':attribute অবশ্যই একটি অ্যারে হতে হবে।',
    'before' => ':attribute অবশ্যই :date এর আগে একটি তারিখ হবে।',
    'before_or_equal' => ':attribute অবশ্যই :date এর আগে বা সমান একটি তারিখ হবে।',
    'between' => [
        'array' => ':attribute অবশ্যই :min এবং :max আইটেমের মধ্যে থাকতে হবে।',
        'file' => ':attribute অবশ্যই :min এবং :max কিলোবাইটের মধ্যে হতে হবে।',
        'numeric' => ':attribute অবশ্যই :min এবং :max এর মধ্যে হতে হবে।',
        'string' => ':attribute অবশ্যই :min এবং :max অক্ষরের মধ্যে হতে হবে।',
    ],
    'boolean' => ':attribute ক্ষেত্র সত্য বা মিথ্যা হতে হবে।',
    'confirmed' => ':attribute নিশ্চিতকরণ মেলে না।',
    'current_password' => 'পাসওয়ার্ডটি সঠিক নয়।',
    'date' => ':attribute একটি বৈধ তারিখ নয়।',
    'date_equals' => ':attribute অবশ্যই :date এর সমান একটি তারিখ হবে।',
    'date_format' => ':attribute ফরম্যাট :format এর সাথে মেলে না।',
    'declined' => ':attribute অবশ্যই অস্বীকার করা হবে।',
    'declined_if' => ':attribute অবশ্যই অস্বীকার করা হবে যখন :other হল :value।',
    'different' => ':attribute এবং :other অবশ্যই ভিন্ন হতে হবে।',
    'digits' => ':attribute অবশ্যই :digits অঙ্ক হতে হবে।',
    'digits_between' => ':attribute অবশ্যই :min এবং :max অঙ্কের মধ্যে হতে হবে।',
    'dimensions' => ':attribute এর অবৈধ ছবির মাত্রা রয়েছে।',
    'distinct' => ':attribute ক্ষেত্রের একটি ডুপ্লিকেট মান রয়েছে।',
    'doesnt_start_with' => ':attribute নিম্নলিখিতগুলির সাথে শুরু হতে পারে না: :values।',
    'email' => ':attribute একটি বৈধ ইমেইল ঠিকানা হতে হবে।',
    'ends_with' => ':attribute অবশ্যই নিম্নলিখিতগুলির একটি দিয়ে শেষ হতে হবে: :values।',
    'enum' => 'নির্বাচিত :attribute অবৈধ।',
    'exists' => 'নির্বাচিত :attribute অবৈধ।',
    'file' => ':attribute অবশ্যই একটি ফাইল হতে হবে।',
    'filled' => ':attribute ক্ষেত্রের একটি মান থাকতে হবে।',
    'gt' => [
        'array' => ':attribute অবশ্যই :value আইটেমের চেয়ে বেশি থাকতে হবে।',
        'file' => ':attribute অবশ্যই :value কিলোবাইটের চেয়ে বড় হতে হবে।',
        'numeric' => ':attribute অবশ্যই :value এর চেয়ে বড় হতে হবে।',
        'string' => ':attribute অবশ্যই :value অক্ষরের চেয়ে বড় হতে হবে।',
    ],
    'gte' => [
        'array' => ':attribute অবশ্যই :value আইটেম বা তার বেশি থাকতে হবে।',
        'file' => ':attribute অবশ্যই :value কিলোবাইটের চেয়ে বেশি বা সমান হতে হবে।',
        'numeric' => ':attribute অবশ্যই :value এর চেয়ে বেশি বা সমান হতে হবে।',
        'string' => ':attribute অবশ্যই :value অক্ষরের চেয়ে বেশি বা সমান হতে হবে।',
    ],
    'image' => ':attribute অবশ্যই একটি ছবি হতে হবে।',
    'in' => 'নির্বাচিত :attribute অবৈধ।',
    'in_array' => ':attribute ক্ষেত্র :other তে বিদ্যমান নেই।',
    'integer' => ':attribute অবশ্যই একটি পূর্ণসংখ্যা হতে হবে।',
    'ip' => ':attribute অবশ্যই একটি বৈধ IP ঠিকানা হতে হবে।',
    'ipv4' => ':attribute অবশ্যই একটি বৈধ IPv4 ঠিকানা হতে হবে।',
    'ipv6' => ':attribute অবশ্যই একটি বৈধ IPv6 ঠিকানা হতে হবে।',
    'json' => ':attribute অবশ্যই একটি বৈধ JSON স্ট্রিং হতে হবে।',
    'lt' => [
        'array' => ':attribute অবশ্যই :value আইটেমের চেয়ে কম থাকতে হবে।',
        'file' => ':attribute অবশ্যই :value কিলোবাইটের চেয়ে কম হতে হবে।',
        'numeric' => ':attribute অবশ্যই :value এর চেয়ে কম হতে হবে।',
        'string' => ':attribute অবশ্যই :value অক্ষরের চেয়ে কম হতে হবে।',
    ],
    'lte' => [
        'array' => ':attribute অবশ্যই :value আইটেমের চেয়ে বেশি না থাকতে হবে।',
        'file' => ':attribute অবশ্যই :value কিলোবাইটের চেয়ে কম বা সমান হতে হবে।',
        'numeric' => ':attribute অবশ্যই :value এর চেয়ে কম বা সমান হতে হবে।',
        'string' => ':attribute অবশ্যই :value অক্ষরের চেয়ে কম বা সমান হতে হবে।',
    ],
    'mac_address' => ':attribute অবশ্যই একটি বৈধ MAC ঠিকানা হতে হবে।',
    'max' => [
        'array' => ':attribute এর :max আইটেমের চেয়ে বেশি থাকতে পারে না।',
        'file' => ':attribute অবশ্যই :max কিলোবাইটের চেয়ে বেশি না হতে হবে।',
        'numeric' => ':attribute অবশ্যই :max এর চেয়ে বেশি না হতে হবে।',
        'string' => ':attribute অবশ্যই :max অক্ষরের চেয়ে বেশি না হতে হবে।',
    ],
    'mimes' => ':attribute অবশ্যই ফাইলের ধরনের একটি হতে হবে: :values।',
    'mimetypes' => ':attribute অবশ্যই ফাইলের ধরনের একটি হতে হবে: :values।',
    'min' => [
        'array' => ':attribute এর অন্তত :min আইটেম থাকতে হবে।',
        'file' => ':attribute অবশ্যই অন্তত :min কিলোবাইট হতে হবে।',
        'numeric' => ':attribute অবশ্যই অন্তত :min হতে হবে।',
        'string' => ':attribute অবশ্যই অন্তত :min অক্ষর হতে হবে।',
    ],
    'multiple_of' => ':attribute অবশ্যই :value এর একটি গুণিতক হতে হবে।',
    'not_in' => 'নির্বাচিত :attribute অবৈধ।',
    'not_regex' => ':attribute ফরম্যাট অবৈধ।',
    'numeric' => ':attribute অবশ্যই একটি সংখ্যা হতে হবে।',
    'password' => [
        'letters' => ':attribute এ অন্তত একটি অক্ষর থাকতে হবে।',
        'mixed' => ':attribute এ অন্তত একটি বড় এবং একটি ছোট অক্ষর থাকতে হবে।',
        'numbers' => ':attribute এ অন্তত একটি সংখ্যা থাকতে হবে।',
        'symbols' => ':attribute এ অন্তত একটি চিহ্ন থাকতে হবে।',
        'uncompromised' => 'দেওয়া :attribute ডেটা লিকে প্রদর্শিত হয়েছে। অনুগ্রহ করে একটি ভিন্ন :attribute নির্বাচন করুন।',
    ],
    'present' => ':attribute ক্ষেত্র উপস্থিত থাকতে হবে।',
    'prohibited' => ':attribute ক্ষেত্র নিষিদ্ধ।',
    'prohibited_if' => ':attribute ক্ষেত্র নিষিদ্ধ যখন :other হল :value।',
    'prohibited_unless' => ':attribute ক্ষেত্র নিষিদ্ধ যদি না :other :values এ থাকে।',
    'prohibits' => ':attribute ক্ষেত্র :other কে উপস্থিত থেকে নিষিদ্ধ করে।',
    'regex' => ':attribute ফরম্যাট অবৈধ।',
    'required' => ':attribute ক্ষেত্র প্রয়োজনীয়।',
    'required_array_keys' => ':attribute ক্ষেত্রে অবশ্যই এর জন্য এন্ট্রি থাকতে হবে: :values।',
    'required_if' => ':attribute ক্ষেত্র প্রয়োজনীয় যখন :other হল :value।',
    'required_unless' => ':attribute ক্ষেত্র প্রয়োজনীয় যদি না :other :values এ থাকে।',
    'required_with' => ':attribute ক্ষেত্র প্রয়োজনীয় যখন :values উপস্থিত।',
    'required_with_all' => ':attribute ক্ষেত্র প্রয়োজনীয় যখন :values উপস্থিত।',
    'required_without' => ':attribute ক্ষেত্র প্রয়োজনীয় যখন :values উপস্থিত নয়।',
    'required_without_all' => ':attribute ক্ষেত্র প্রয়োজনীয় যখন :values এর কোনোটি উপস্থিত নয়।',
    'same' => ':attribute এবং :other অবশ্যই মিলতে হবে।',
    'size' => [
        'array' => ':attribute অবশ্যই :size আইটেম থাকতে হবে।',
        'file' => ':attribute অবশ্যই :size কিলোবাইট হতে হবে।',
        'numeric' => ':attribute অবশ্যই :size হতে হবে।',
        'string' => ':attribute অবশ্যই :size অক্ষর হতে হবে।',
    ],
    'starts_with' => ':attribute অবশ্যই নিম্নলিখিতগুলির একটি দিয়ে শুরু হতে হবে: :values।',
    'string' => ':attribute অবশ্যই একটি স্ট্রিং হতে হবে।',
    'timezone' => ':attribute অবশ্যই একটি বৈধ টাইম জোন হতে হবে।',
    'unique' => ':attribute ইতিমধ্যে নেওয়া হয়েছে।',
    'uploaded' => ':attribute আপলোড করতে ব্যর্থ।',
    'url' => ':attribute অবশ্যই একটি বৈধ URL হতে হবে।',
    'uuid' => ':attribute অবশ্যই একটি বৈধ UUID হতে হবে।',

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | Here you may specify custom validation messages for attributes using the
    | convention "attribute.rule" to name the lines. This makes it quick to
    | specify a specific custom language line for a given attribute rule.
    |
    */

    'custom' => [
        'attribute-name' => [
            'rule-name' => 'custom-message',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Attributes
    |--------------------------------------------------------------------------
    |
    | The following language lines are used to swap our attribute placeholder
    | with something more reader friendly such as "E-Mail Address" instead
    | of "email". This simply helps us make our message more expressive.
    |
    */

    'attributes' => [],

];

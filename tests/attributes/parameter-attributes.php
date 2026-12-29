<?php

class VariantData
{
    public function __construct(
        #[Exists(Variant::class, 'id')]
        public int|Optional $id,

        public int|null $media_id,

        #[RequiredWithout('id'), Filled, StringType, Max(255)]
        public string $title,

        #[RequiredWithout('id'), Numeric, Min(0)]
        public string $price,

        #[Min(0)]
        public int $min_stock = 3,
    ) {
    }

    public function inlineParam(#[Short] int $id, #[Other] string $name)
    {
        return $id;
    }

    public function ownLineParam(
        #[Min(0)]
        int $limit,
        #[Max(10)]
        int $cap = 5,
    ) {
    }

    public function commentParam(
        #[Min(0)] // range check
        public int $floor,
    ) {
    }

    public function blankLineParam(
        #[Min(0)]

        public int $id,
    ) {
    }

    public function mixedGroupsParam(
        #[A] #[B]
        public int $first,
        #[A]
        #[B] public int $second,
        #[A]

        #[B]
        public int $third,
    ) {
    }
}

$closure = function (
    #[Min(0)]
    int $limit,
    #[Max(1)] int $cap
) {
    return $limit;
};

$arrow = fn (
    #[Min(0)]
    int $limit
) => $limit;

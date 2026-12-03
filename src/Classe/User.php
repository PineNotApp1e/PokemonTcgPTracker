<?php
namespace App\Classe;

class User
{
    private array $collection =  [];
    public function __construct(
        private string $username,
        private string $email,
        private string $user_passeword,
        private string $user_friend_id,
        private string $user_level,
        private bool $isAdmin
    ) { }

    public function CreateCollection(array $Collection)
    {
        $this->collection = $Collection;
    }
    public function AddCard(string $name, int $number)
    {
        $this->collection[$name] = ($this->collection[$name] ?? 0) + $number;
    }
     
    public function getCollection(): array
    {
        return $this->collection;
    }
}
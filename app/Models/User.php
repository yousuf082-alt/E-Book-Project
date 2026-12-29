<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

       public function orders(){
            return $this->hasMany(Order::class);
        }

    /**
     * Has this member bought (and paid for) the given title?
     * PDFs and audio editions unlock only on a paid digital order. Audio orders
     * placed before the switch to digital (type "physical") stay unlocked.
     */
    public function hasPurchased(Book $book): bool
    {
        return $this->orders()
            ->where(fn ($q) => $book->isDigital()
                ? $q->where(fn ($d) => $d->where('type', 'digital')->where('status', 'paid'))
                    ->when($book->isCd(), fn ($w) => $w->orWhere(fn ($l) => $l->where('type', 'physical')->where('status', '!=', 'cancelled')))
                : $q->where('type', 'physical')->where('status', '!=', 'cancelled'))
            ->whereHas('items', fn ($q) => $q->where('book_id', $book->id))
            ->exists();
    }
              public function isadmin(){
                return $this->role === 'admin';

              }

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];
}

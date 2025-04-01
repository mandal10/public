<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Passport\HasApiTokens;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
                            'slug',
                            'role_id',
                            'username',
                            'name',
                            'email',
                            'contact',
                            'password',
                            'avtar',
                            'address',
                            'balance',
                            'status',
                          ];
                          
                          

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

    /**
     * @method helps to define relation between user and role
     * @param
     * @return relation
     */
    public function role():HasOne
    {
        return $this->hasOne(Role::class,'id','role_id');
    }

    /**
     * @method Get user role
     * @param
     * @return role
     */ 
    public function getRole()
    {
        return $this->belongsTo(Role::class,'role_id','id');
    }

    /**
     * @method get user orders added by(inentory)
     * @param
     * @return relation
     */
    public function getOrders():HasMany
    {
        return $this->hasMany(Order::class,'added_by');
    }

     /**
     * @method get user orderDetail assigned to patternCutter
     * @param
     * @return relation
     */
    public function getOrderDetail():HasMany
    {
        return $this->hasMany(OrderDetail::class,'pattern_cutter_assign_to','id');
    }

    /**
     * @method get user orderDetail assigned to Alteration Man
     * @param
     * @return relation
     */
    public function getAlterationOrderDetail():HasMany
    {
        return $this->hasMany(OrderDetail::class,'altration_assign_to','id');
    }

    /**
     * @method helps to define relation between users and its incentive
     */
    public function getIncentive():HasMany
    {
        return $this->hasMany(Incentive::class,'beneficiary_id','id');
    }

    /**
     * @method get user specific role name
     * @param
     * @return relation
     */
    public function getRoleName(){
        return $this->role()->first();
    }
}

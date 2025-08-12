<?php
declare(strict_types=1);

namespace Modules\Auth\Traits;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\Auth\Models\OAuthAccount;

trait HasOAuthAccounts
{
    /**
     * @return HasMany<OAuthAccount>
     */
    public function oauthAccounts(): HasMany
    {
        return $this->hasMany(OAuthAccount::class, 'user_id');
    }

    /**
     * @param string $provider
     * @return bool
     */
    public function hasProvider(string $provider): bool
    {
        return $this->oauthAccounts()
            ->where('provider', $provider)
            ->exists();
    }

    /**
     * @param string $provider
     * @return OAuthAccount|null
     */
    public function getProvider(string $provider): ?OAuthAccount
    {
        return $this->oauthAccounts()
            ->where('provider', $provider)
            ->first();
    }

    /**
     * @param string $provider
     * @return bool|null
     */
    public function detachProvider(string $provider): ?bool
    {
        $account = $this->getProvider($provider);
        if ($account)
            return $account->delete();

        return null;
    }
}

<?php
/**
 * Created by PhpStorm.
 * User: hafiq
 * Date: 19/07/2018
 * Time: 2:20 PM
 */

namespace App\Models\Repository;

use App\Models\RoleUser;
use App\Models\Traits\JsGridTrait;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class UserRepository extends BaseRepository
{
    use JsGridTrait;

    public function __construct(User $model)
    {
        parent::__construct($model);
    }

    public function delete($id)
    {
        if ($id == Auth::user()->id) {
            return false;
        } else {
            $removeUser = $this->getQuery()->find($id);
            try {
                $removeUser->delete();
                RoleUser::where('user_id', $removeUser->id)->delete();
            } catch (\Exception $exception) {

            }

            return true;
        }
    }

    public function jsGrid($request)
    {
        $query = $this->getQuery()->with('createdBy');

        if ($request->username) {
            $query = $query->where('username', "LIKE", "%$request->username%");
        }

        if ($request->email) {
            $query = $query->where('email', "LIKE", "%$request->email%");
        }

        if ($request->active != "") {
            $query = $query->where('active', $request->active);
        }

        if ($request->sortField) {
            $query = $query->orderBy($request->sortField, $request->sortOrder);
        }

        $query = $query->paginate($request->pageSize, ['*'], 'page', $request->pageIndex);

        return $this->getData($query);
    }
}
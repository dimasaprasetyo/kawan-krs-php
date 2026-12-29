<?php

namespace App\Services;

use App\Traits\Audit;
use App\Traits\Identifier;
use App\Traits\Pagination;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

abstract class DefaultService implements ServiceInterface
{
    use Audit;
    use Identifier;
    use Pagination;

    protected array $results = [];

    abstract protected function process(array $dto): void;

    public function rules(array $data): array
    {
        return [];
    }

    public function messages(array $data): array
    {
        return [];
    }

    public function execute(array $inputData, bool $subService = false): array
    {
        $this->results = [
            'response_code' => 200,
            'error' => null,
            'message' => null,
            'data' => null,
        ];

        if (! $subService) {
            DB::beginTransaction();
            try {
                $rules = $this->rules($inputData);
                if (! empty($rules)) {
                    $validator = Validator::make($inputData, $rules, $this->messages($inputData));
                    if ($validator->fails()) {
                        throw new HttpResponseException(response()->json($validator->errors(), 422));
                    }
                }

                $this->process($inputData);
                DB::commit();
            } catch (HttpResponseException $ex) {
                DB::rollBack();
                $this->results['response_code'] = 422;
                $this->results['error'] = $ex;
                $this->results['message'] = $ex->getResponse()->getContent();
            } catch (\Exception $ex) {
                DB::rollBack();
                $this->results['response_code'] = $ex->getCode() == 0 ? 500 : $ex->getCode();

                if (strlen((string) $this->results['response_code']) > 3) {
                    $this->results['response_code'] = 500;
                }

                $this->results['error'] = $ex;
                $this->results['message'] = $ex->getMessage();
            }

            return $this->results;
        } else {
            $this->process($inputData);

            return $this->results;
        }
    }
}

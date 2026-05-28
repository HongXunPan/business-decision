# business-decision

`hongxunpan/business-decision` 用于表达业务动作是否允许执行，以及不允许时的结构化原因。

当前包处于 skeleton 阶段，先锁定包名、Composer 包名与命名空间：

- GitHub 仓库：`HongXunPan/business-decision`
- Composer 包：`hongxunpan/business-decision`
- PHP 命名空间：`HongXunPan\BusinessDecision\`

## 定位

本包计划承接：

- 业务拒绝原因对象，例如 `BusinessError`；
- 业务决策结果对象，例如 `BusinessDecision`；
- 错误目录基类，例如 `BusinessErrorCatalog`；
- decision / error guard，例如 `throwIfDenied()`、`throwIfError()`。

本包不承接：

- HTTP response；
- simple-framework 的 `ApiException`；
- ORM / DB 查询；
- 权限系统；
- 具体业务错误文案；
- 具体业务 Ability 规则。

## 当前阶段

当前仅提供最小包标识类与 skeleton 测试。第一批 core 实现前，以父任务单与计划文档为准：

- `code/composer-packages/任务/2026-05/2026-05-28-business-decision-拆包计划.md`
- `计划/共享Composer包工作区规划-v0.1/08-business-decision包拆包计划-v0.1.md`

## 验证

```bash
composer validate --strict
composer test
```

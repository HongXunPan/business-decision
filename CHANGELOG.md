# 更新日志

本文档记录 `hongxunpan/business-decision` 的重要变更。

当前项目尚未发布稳定版本。

## [Unreleased]

### Added

- 增加 `BusinessDecision`，用于表达业务动作 `allowed / denied` 决策结果。
- 增加 `BusinessError`，用于表达结构化业务拒绝原因。
- 增加 `BusinessErrorCatalog`，支持 `make()`、`when()` 与 `decisionWhen()`。
- 增加 `BusinessDecisionException` 与 `UndefinedBusinessErrorException`。
- 建立命名空间 `HongXunPan\BusinessDecision\`。
- 增加包标识类 `Package` 与 core 测试。

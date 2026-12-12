# The OpenAPI spec follows live responses, not the football-data.org docs

football-data.org publishes no OpenAPI spec, and its v4 docs contradict both themselves and the live API. For example, they disagree on enum values for `status` and `stage` and on `limit` ranges, still show v2 score keys, give `error` as a string when the API sends an integer, and show `odds`/`aggregations` as objects when the free tier returns a message instead. So `swagger.json` is written by hand from real responses, and the live response wins over the docs wherever they differ.

Response schemas are deliberately lenient: scalars are nullable and nothing is `required`. The exceptions are `resultSet.count`, the four always-present `score` keys, and the `oneOf` branch keys Jane needs to tell `OddsAvailable` from `OddsUnavailable` and the aggregations object from its string. A surprise `null` or a missing field must not break deserialization in the generated SDK. Enums appear only on request parameters; response values stay plain strings.

Data the docs show only for paid plans is still modelled: the `Match` detail fields as optional properties, and `odds`/`aggregations` as a `oneOf` of the paid shape and the free-tier message. That way a paid key gets typed data and a free key still deserializes.

## Considered Options

- **Strict schemas from the docs**: rejected. Real responses would fail to deserialize (e.g. `coach.firstName: null`, or `odds: {msg}`).
- **Only what the free tier returns**: rejected. A paid subscription would have its goals, lineups, odds and aggregations silently dropped.

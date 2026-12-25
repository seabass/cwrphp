# Contributing

Contributions are welcome. Please open an issue first for anything larger than a bug fix, so the
approach can be agreed before you spend time on it.

Pull requests are accepted on [GitHub](https://github.com/seabass/cwrphp).

## Pull requests

- **Cite the specification.** Record layouts and edits must match a CISAC document. Name the
  document and revision (e.g. CWR19-1070R1, section 4.6) in the pull request, and add it to `docs/`
  if it is not there yet.
- **Add tests.** Every fix or feature needs a test in `tests/Unit`. Layout changes need a
  record-layout or round-trip test; new edits need a validation test that fails without the change.
- **Keep fixtures anonymous.** Real CWR/CRD files contain personal and commercial data. Redact names,
  IPI numbers and work identifiers before committing a fixture.
- **Do not hand-edit generated files.** `SenderID.php`, `SocietyCode.php` and the CRD record classes
  are produced by the scripts in `lib/generators/`; change the generator and regenerate.
- **Document behaviour changes.** Update `README.md`, the relevant notes in `docs/`, and add an entry
  under `Unreleased` in `CHANGELOG.md`.
- **Follow SemVer.** Do not break the public API without a major version bump.
- **One change per pull request.** Send unrelated changes separately.

## Running tests

``` bash
$ composer test
```

## Coding standard and static analysis

``` bash
$ composer ecs        # check
$ composer ecs:fix    # fix
$ composer phpstan
```

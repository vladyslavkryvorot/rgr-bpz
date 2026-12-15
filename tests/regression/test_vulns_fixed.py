import pytest

from exploits import poc

@pytest.mark.parametrize("scenario", poc.ALL, ids=lambda f: f.__name__.split("_")[0].upper())
def test_vulnerability_is_not_exploitable(scenario):
    result = scenario(None)
    assert not result.exploited, f"{result.vid} ({result.level}): {result.title} — {result.detail}"
